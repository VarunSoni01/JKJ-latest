<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Phonepe extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Phonepe_model');
        $this->load->library('Phonepe_lib');
        $this->load->helper('url');
        $this->output->set_content_type('application/json');
    }

    /**
     * POST /api/phonepe/initiate
     * body: { amount, merchantOrderId (optional), customer: {name,email,phone}, message (optional) }
     */
    public function initiate()
    {
        try {
            // Parse input
            $input = json_decode(trim(file_get_contents('php://input')), true);
            if (empty($input) || !isset($input['amount'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'amount is required'));
                return;
            }

            $amount = intval($input['amount']);
            $merchantOrderId = !empty($input['merchantOrderId']) ? $input['merchantOrderId'] : 'ORDER_' . time();
            $customer = isset($input['customer']) ? $input['customer'] : array();
            $message = isset($input['message']) ? $input['message'] : 'Payment for order ' . $merchantOrderId;

            // Redirect URL - where PhonePe will redirect user after payment
            $redirectUrl = site_url('api/phonepe/callback');

            // Call PhonePe initiate API via library
            $result = $this->phonepe_lib->initiate_payment($merchantOrderId, $amount, $redirectUrl, $customer);

            // Check if token or payment failed
            if (!$result['success']) {
                $errorMsg = isset($result['error']) ? $result['error'] : 'Payment initiation failed';
                $httpCode = isset($result['http_code']) ? $result['http_code'] : 500;

                http_response_code($httpCode);
                echo json_encode(array(
                    'success' => false,
                    'error' => $errorMsg,
                    'details' => $result,
                    'debug' => array(
                        'merchantOrderId' => $merchantOrderId,
                        'amount' => $amount,
                        'redirectUrl' => $redirectUrl
                    )
                ));
                return;
            }

            // Parse successful response
            $httpCode = $result['http_code'];
            $responseData = isset($result['response']) ? $result['response'] : array();
            $redirectPaymentUrl = isset($responseData['redirectUrl']) ? $responseData['redirectUrl'] : null;

            log_message('debug', 'PhonePe Payment Response: ' . json_encode($responseData));

            // Store transaction in database
            $phonepeTxnId = $merchantOrderId; // Use merchant order ID as txn ID
            $this->Phonepe_model->insert_transaction($merchantOrderId, $amount, $responseData, $phonepeTxnId, $redirectPaymentUrl);
            $this->Phonepe_model->update_transaction_status($merchantOrderId, 'PENDING', $responseData, $phonepeTxnId, $redirectPaymentUrl);

            // Return redirect URL to frontend
            if (!empty($redirectPaymentUrl)) {
                echo json_encode(array(
                    'success' => true,
                    'merchantOrderId' => $merchantOrderId,
                    'redirectUrl' => $redirectPaymentUrl,
                    'message' => 'Payment initiated successfully. Redirect user to payment page.'
                ));
            } else {
                http_response_code(400);
                echo json_encode(array(
                    'success' => false,
                    'error' => 'No redirect URL received from PhonePe',
                    'merchantOrderId' => $merchantOrderId,
                    'response' => $responseData
                ));
            }
        } catch (Exception $e) {
            // Handle exceptions
            log_message('error', 'PhonePe Payment Initiation Error: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(array(
                'success' => false,
                'error' => 'Error initiating payment: ' . $e->getMessage()
            ));
        }
    }

    /**
     * POST /api/phonepe/callback
     * PhonePe will POST result here. We verify signature and update transaction.
     */
    public function callback()
    {
        $payloadJson = trim(file_get_contents('php://input'));
        $signatureHeader = $this->phonepe_lib->CI->input->get_request_header($this->phonepe_lib->signature_header, TRUE);

        // try GET header fallback (lowercase)
        if (empty($signatureHeader)) {
            $signatureHeader = $this->phonepe_lib->CI->input->get_request_header(strtolower($this->phonepe_lib->signature_header), TRUE);
        }

        // Verify
        $verified = $this->phonepe_lib->verify_signature($payloadJson, $signatureHeader);

        if (!$verified) {
            http_response_code(400);
            echo json_encode(array('error' => 'signature verification failed'));
            return;
        }

        $data = json_decode($payloadJson, true);
        if (empty($data) || !isset($data['merchantOrderId'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'invalid payload'));
            return;
        }

        $orderId = $data['merchantOrderId'];
        $status = isset($data['status']) ? $data['status'] : 'unknown';

        $this->Phonepe_model->update_transaction_status($orderId, $status, $data);

        // Respond with success to phonepe
        echo json_encode(array('success' => true));
    }

    /**
     * GET /api/phonepe/verify/{merchantOrderId}
     * Returns local transaction record. Optionally you may call PhonePe verify API here.
     */
    public function verify($merchantOrderId = null)
    {
        if (empty($merchantOrderId)) {
            http_response_code(400);
            echo json_encode(array('error' => 'merchantOrderId required'));
            return;
        }

        $tx = $this->Phonepe_model->get_transaction_by_orderid($merchantOrderId);
        if (empty($tx)) {
            http_response_code(404);
            echo json_encode(array('error' => 'transaction not found'));
            return;
        }

        echo json_encode($tx);
    }

    /**
     * GET /api/phonepe/status/{merchantOrderId}
     * Calls PhonePe status API then updates local record.
     */
    public function status($merchantOrderId = null)
    {
        if (empty($merchantOrderId)) {
            http_response_code(400);
            echo json_encode(array('error' => 'merchantOrderId required'));
            return;
        }
        $remote = $this->phonepe_lib->check_status($merchantOrderId);
        $decoded = isset($remote['api_decoded']) ? $remote['api_decoded'] : array();
        $status = isset($decoded['code']) ? $decoded['code'] : 'unknown';
        $phonepeTxnId = isset($decoded['transactionId']) ? $decoded['transactionId'] : null;
        $instrumentUrl = isset($decoded['instrumentResponse']['redirectInfo']['url']) ? $decoded['instrumentResponse']['redirectInfo']['url'] : null;
        $this->Phonepe_model->update_transaction_status($merchantOrderId, $status, $decoded, $phonepeTxnId, $instrumentUrl);
        echo json_encode(array(
            'merchantOrderId' => $merchantOrderId,
            'status' => $status,
            'phonepeTxnId' => $phonepeTxnId,
            'instrumentUrl' => $instrumentUrl,
            'api' => $decoded,
            'raw' => $remote['api_raw']
        ));
    }
}
