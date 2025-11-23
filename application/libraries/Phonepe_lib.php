<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Phonepe_lib
{
    protected $CI;
    protected $env;
    protected $merchant_id;
    protected $merchant_key;
    protected $base_urls;
    protected $signature_header;
    protected $salt_key;
    protected $salt_index;
    public $initiate_path;
    public $verify_path;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->config->load('phonepe', TRUE);

        $this->env              = $this->CI->config->item('phonepe_env', 'phonepe') ?: 'sandbox';
        $this->merchant_id      = $this->CI->config->item('phonepe_merchant_id', 'phonepe') ?: '';
        $this->merchant_key     = $this->CI->config->item('phonepe_merchant_key', 'phonepe') ?: '';
        $this->base_urls        = $this->CI->config->item('phonepe_base_urls', 'phonepe') ?: array();
        $this->signature_header = $this->CI->config->item('phonepe_signature_header', 'phonepe') ?: 'X-PHONEPE-SIGNATURE';
        $this->salt_key         = $this->CI->config->item('phonepe_salt_key', 'phonepe') ?: '';
        $this->salt_index       = $this->CI->config->item('phonepe_salt_index', 'phonepe') ?: '1';
        $this->initiate_path    = $this->CI->config->item('phonepe_initiate_path', 'phonepe') ?: '/pg/v1/pay';
        $this->verify_path      = $this->CI->config->item('phonepe_verify_path', 'phonepe') ?: '/pg/v1/status';

        $base = isset($this->base_urls[$this->env]) ? $this->base_urls[$this->env] : '';
        log_message('debug', 'PhonePe Config Loaded: env=' . $this->env . ' merchant_id=' . $this->merchant_id . ' base_url=' . $base);
    }

    public function get_base_url()
    {
        return isset($this->base_urls[$this->env]) ? $this->base_urls[$this->env] : '';
    }

    // Build initiate payload: JSON -> base64 -> X-VERIFY -> wrapper {request: b64}
    public function create_initiate_payload($merchantOrderId, $amount, $callbackUrl, $customer = array())
    {
        $amt = (int)$amount;
        if ($amt < 1000) {
            $amt = $amt * 100; // convert rupees to paise if it looks like rupees
        }

        // Extract customer details or use defaults
        $userId = isset($customer['userId']) ? $customer['userId'] : 'MUID' . time();
        $phone = isset($customer['phone']) ? $customer['phone'] : '9999999999';

        $payload = array(
            'merchantId'            => $this->merchant_id,
            'merchantTransactionId' => (string)$merchantOrderId,
            'merchantUserId'        => (string)$userId,
            'amount'                => $amt,
            'redirectUrl'           => $callbackUrl,
            'redirectMode'          => 'REDIRECT',
            'callbackUrl'           => $callbackUrl,
            'mobileNumber'          => $phone,
            'paymentInstrument'     => array(
                'type' => 'PAY_PAGE'
            )
        );

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $b64  = base64_encode($json);
        $signature   = $this->build_x_verify($b64, $this->initiate_path);
        $requestBody = json_encode(array('request' => $b64), JSON_UNESCAPED_SLASHES);

        return array(
            'payload'      => $payload,
            'json'         => $json,
            'base64'       => $b64,
            'signature'    => $signature,
            'request_body' => $requestBody
        );
    }

    // X-VERIFY = sha256(base64Payload + path + saltKey) + "###" + saltIndex
    protected function build_x_verify($base64Payload, $path)
    {
        $raw  = $base64Payload . $path . $this->salt_key;
        $hash = hash('sha256', $raw);
        return $hash . '###' . $this->salt_index;
    }

    // Basic helper for callback verification (may differ per official spec)
    public function verify_signature($payloadJson, $signature)
    {
        if (empty($this->salt_key)) return false;
        $b64 = base64_encode($payloadJson);
        $expected = hash('sha256', $b64 . $this->initiate_path . $this->salt_key) . '###' . $this->salt_index;
        return hash_equals($expected, $signature);
    }

    // Generic HTTP helper
    public function send_request($path, $method = 'POST', $payloadJson = null, $extraHeaders = array())
    {
        $url = rtrim($this->get_base_url(), '/') . $path;

        $ch = curl_init();
        $headers = array('Content-Type: application/json');
        if ($payloadJson !== null) {
            $headers[] = 'Content-Length: ' . strlen($payloadJson);
        }
        if (!empty($extraHeaders)) {
            $headers = array_merge($headers, $extraHeaders);
        }

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // enable true in production
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($payloadJson !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $payloadJson);
        }

        $resp = curl_exec($ch);
        $err  = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return array('http_code' => $code, 'response' => $resp, 'error' => $err);
    }

    // Initiate payment
    public function initiate_payment($merchantOrderId, $amount, $callbackUrl, $customer = array())
    {
        $init   = $this->create_initiate_payload($merchantOrderId, $amount, $callbackUrl, $customer);
        $path   = $this->initiate_path;

        log_message('debug', 'PhonePe Initiate Request URL: ' . rtrim($this->get_base_url(), '/') . $path);
        log_message('debug', 'PhonePe Initiate Payload (base64): ' . $init['base64']);
        log_message('debug', 'PhonePe Initiate X-VERIFY: ' . $init['signature']);

        $resp   = $this->send_request($path, 'POST', $init['request_body'], array('X-VERIFY: ' . $init['signature']));
        $decode = json_decode($resp['response'], true);

        log_message('debug', 'PhonePe Initiate Response HTTP Code: ' . $resp['http_code']);
        log_message('debug', 'PhonePe Initiate Response Body: ' . $resp['response']);
        if (!empty($resp['error'])) {
            log_message('error', 'PhonePe Initiate cURL Error: ' . $resp['error']);
        }

        return array('init' => $init, 'api_raw' => $resp, 'api_decoded' => $decode);
    }

    // Check status: /pg/v1/status/{merchantId}/{merchantTransactionId}
    public function check_status($merchantOrderId)
    {
        $path = rtrim($this->verify_path, '/') . '/' . urlencode($this->merchant_id) . '/' . urlencode($merchantOrderId);
        $sig  = $this->build_x_verify('', $path); // some specs use empty base64 for status
        $resp = $this->send_request($path, 'GET', null, array('X-VERIFY: ' . $sig));
        $decode = json_decode($resp['response'], true);
        return array('api_raw' => $resp, 'api_decoded' => $decode);
    }
}
