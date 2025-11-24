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
     * GET/POST /api/phonepe/callback
     * PhonePe redirects user here after payment. Get status from URL params.
     */
    public function callback()
    {
        // Set content type to HTML for displaying views
        $this->output->set_content_type('text/html');

        // PhonePe Checkout API redirects with txnId in query string
        $txnId = $this->input->get('txnId');

        // Log all query params to see what PhonePe sends
        log_message('debug', 'PhonePe Callback Query Params: ' . json_encode($this->input->get()));

        if (empty($txnId)) {
            // Fallback: try POST data
            $postData = json_decode(trim(file_get_contents('php://input')), true);
            $txnId = isset($postData['merchantOrderId']) ? $postData['merchantOrderId'] : null;
        }

        if (empty($txnId)) {
            // Show error page to user
            $this->load->view('user/payment_error', array(
                'error' => 'Invalid payment callback - missing transaction ID'
            ));
            return;
        }

        // Get transaction from database
        $tx = $this->Phonepe_model->get_transaction_by_orderid($txnId);

        if (empty($tx)) {
            $this->load->view('user/payment_error', array(
                'error' => 'Transaction not found: ' . $txnId
            ));
            return;
        }

        // PhonePe only sends txnId in redirect, no status info
        // Real status comes from webhook endpoint (see webhook() method above)

        log_message('debug', 'PhonePe Callback Params: ' . json_encode($this->input->get()));

        // Check if webhook already updated the status
        $status = isset($tx['status']) ? $tx['status'] : 'PENDING';

        // If webhook hasn't fired yet, status will be PENDING
        // Show "processing" page and maybe add JavaScript to poll for updates
        $paymentSuccess = (strtoupper($status) === 'SUCCESS'); // Assume success for now        // Extract plan info from merchant order ID (format: plan_{planId}_{timestamp})
        $planId = null;
        $amount = isset($tx['amount']) ? $tx['amount'] : 0;

        if (preg_match('/^plan_([a-z]+)_\d+$/', $txnId, $matches)) {
            $planId = $matches[1]; // e.g., "basic", "premium", "professional"
        }

        // Format amount for display (convert paise to rupees)
        $amountDisplay = number_format($amount / 100, 2);

        // Show appropriate page based on payment status
        if ($paymentSuccess && strtoupper($status) === 'COMPLETED') {
            // Extract user info from transaction
            $userId = null;
            $accountType = $planId;

            if (isset($statusResult['response']['metaInfo'])) {
                $metaInfo = $statusResult['response']['metaInfo'];
                $userId = isset($metaInfo['udf1']) ? $metaInfo['udf1'] : null;
                $accountType = isset($metaInfo['udf4']) ? $metaInfo['udf4'] : $planId;
            }

            // Activate user subscription
            if ($userId) {
                $updateData = array(
                    'payment_order_id' => $txnId,
                    'account_type' => $accountType
                );

                $this->db->where('user_id', $userId);
                $this->db->update('pp_users', $updateData);

                log_message('info', "Activated {$accountType} plan for user {$userId}");
            }

            $this->load->view('user/payment_success', array(
                'transaction' => $tx,
                'merchantOrderId' => $txnId,
                'planId' => $planId,
                'amount' => $amountDisplay,
                'status' => $status
            ));
        } else {
            // Payment failed, cancelled, or pending
            $errorMessage = 'Payment was not completed';
            if (strtoupper($status) === 'CANCELLED' || strtoupper($status) === 'CANCELED') {
                $errorMessage = 'Payment was cancelled by user';
            } elseif (strtoupper($status) === 'FAILED') {
                $errorMessage = 'Payment failed';
            } elseif (strtoupper($status) === 'PENDING') {
                $errorMessage = 'Payment is still being processed';
            }

            $this->load->view('user/payment_error', array(
                'error' => $errorMessage,
                'status' => $status,
                'merchantOrderId' => $txnId
            ));
        }
    }

    /**
     * POST /phonepe/webhook
     * PhonePe webhook endpoint to receive payment status updates
     * Configure this URL in PhonePe dashboard: http://yoursite.com/phonepe/webhook
     */
    public function webhook()
    {
        // Get raw POST data
        $rawData = file_get_contents('php://input');
        log_message('debug', 'PhonePe Webhook received: ' . $rawData);

        // Parse JSON payload
        $webhookData = json_decode($rawData, true);

        if (!$webhookData || !isset($webhookData['txnId'])) {
            log_message('error', 'Invalid webhook data received');
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Invalid webhook data']));
            return;
        }

        $txnId = $webhookData['txnId'];
        $status = isset($webhookData['status']) ? $webhookData['status'] : 'UNKNOWN';

        log_message('info', "PhonePe Webhook: Transaction {$txnId} status: {$status}");

        // Update transaction status in database
        $updateData = [
            'status' => $status,
            'webhook_response' => $rawData,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // If payment successful, activate subscription
        if (strtoupper($status) === 'SUCCESS') {
            // Extract plan from transaction ID (format: plan_{planId}_{timestamp})
            if (preg_match('/^plan_([a-z]+)_\d+$/', $txnId, $matches)) {
                $planId = $matches[1];

                // Get transaction to find user
                $transaction = $this->Phonepe_model->get_transaction_by_orderid($txnId);
                if ($transaction) {
                    // TODO: Implement subscription activation
                    // $this->User_model->activate_subscription($transaction['user_id'], $planId, $transaction['amount']);
                    log_message('info', "TODO: Activate plan {$planId} for user");
                }
            }
        }

        $this->Phonepe_model->update_transaction_status($txnId, $status, $updateData);

        // Respond to PhonePe
        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'message' => 'Webhook processed']));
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
