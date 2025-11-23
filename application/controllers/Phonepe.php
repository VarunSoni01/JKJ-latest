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

        $init = $this->phonepe_lib->create_initiate_payload($merchantOrderId, $amount, $callbackUrl, $customer);

        // store transaction locally
        $this->Phonepe_model->insert_transaction($merchantOrderId, $amount, $init['payload']);

        // If you want to forward to PhonePe immediately, use send_request.
        // For now return the constructed payload and signature so frontend can proceed.

        echo json_encode(array(
            'merchantOrderId' => $merchantOrderId,
            'payload' => $init['payload'],
            'signature' => $init['signature'],
            'message' => 'Use these details to call PhonePe endpoint from server or client as per integration.'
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
}
