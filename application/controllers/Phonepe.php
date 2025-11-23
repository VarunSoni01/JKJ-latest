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
     * body: { amount, merchantOrderId (optional), customer: {name,email,phone} }
     */
    public function initiate()
    {
        $input = json_decode(trim(file_get_contents('php://input')), true);
        if (empty($input) || !isset($input['amount'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'amount is required'));
            return;
        }

        $amount = intval($input['amount']);
        $merchantOrderId = !empty($input['merchantOrderId']) ? $input['merchantOrderId'] : 'ORDER' . time();
        $customer = isset($input['customer']) ? $input['customer'] : array();

        // callback URL that PhonePe will call on completion
        $callbackUrl = site_url('api/phonepe/callback');

        // Call PhonePe initiate API via library (uses X-VERIFY signature)
        $result = $this->phonepe_lib->initiate_payment($merchantOrderId, $amount, $callbackUrl, $customer);
        $decoded = isset($result['api_decoded']) && is_array($result['api_decoded']) ? $result['api_decoded'] : array();

        // Typical response structure may include 'success' boolean, 'data' object with instrumentResponse
        $dataNode = isset($decoded['data']) && is_array($decoded['data']) ? $decoded['data'] : $decoded; // fallback
        $phonepeTxnId = isset($dataNode['transactionId']) ? $dataNode['transactionId'] : null;
        $instrumentUrl = isset($dataNode['instrumentResponse']['redirectInfo']['url']) ? $dataNode['instrumentResponse']['redirectInfo']['url'] : null;
        $status = isset($decoded['code']) ? $decoded['code'] : (isset($dataNode['state']) ? $dataNode['state'] : 'created');

        // Store transaction
        $this->Phonepe_model->insert_transaction($merchantOrderId, $amount, $result['init']['payload'], $phonepeTxnId, $instrumentUrl);
        $this->Phonepe_model->update_transaction_status($merchantOrderId, $status, $decoded, $phonepeTxnId, $instrumentUrl);

        echo json_encode(array(
            'merchantOrderId' => $merchantOrderId,
            'status' => $status,
            'phonepeTxnId' => $phonepeTxnId,
            'instrumentUrl' => $instrumentUrl,
            'redirect' => !empty($instrumentUrl),
            'api' => $decoded,
            'debug' => array(
                'http_code' => isset($result['api_raw']['http_code']) ? $result['api_raw']['http_code'] : null,
                'error' => isset($result['api_raw']['error']) ? $result['api_raw']['error'] : null,
                'raw_response' => isset($result['api_raw']['response']) ? $result['api_raw']['response'] : null,
                'request_url' => rtrim($this->phonepe_lib->get_base_url(), '/') . $this->phonepe_lib->initiate_path
            )
        ));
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
