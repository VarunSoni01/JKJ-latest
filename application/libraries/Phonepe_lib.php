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

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->config->load('phonepe', TRUE);
        $cfg = $this->CI->config->item(NULL, 'phonepe');



        if (empty($cfg) || !is_array($cfg)) {
            log_message('error', 'PhonePe config not loaded or empty. Check application/config/phonepe.php');
            $cfg = array();
        }

        $this->env = isset($cfg['phonepe_env']) ? $cfg['phonepe_env'] : 'sandbox';
        $this->merchant_id = isset($cfg['phonepe_merchant_id']) ? $cfg['phonepe_merchant_id'] : '';
        $this->merchant_key = isset($cfg['phonepe_merchant_key']) ? $cfg['phonepe_merchant_key'] : '';
        $this->base_urls = isset($cfg['phonepe_base_urls']) ? $cfg['phonepe_base_urls'] : array();
        $this->signature_header = isset($cfg['phonepe_signature_header']) ? $cfg['phonepe_signature_header'] : 'X-PHONEPE-SIGNATURE';

        // Safe log (do not log secret key)
        $base = isset($this->base_urls[$this->env]) ? $this->base_urls[$this->env] : '';
        log_message('debug', 'PhonePe Config Loaded: env=' . $this->env . ' merchant_id=' . $this->merchant_id . ' base_url=' . $base);
    }

    public function get_base_url()
    {
        return isset($this->base_urls[$this->env]) ? $this->base_urls[$this->env] : '';
    }

    /**
     * Create payload for initiating payment. Adjust to PhonePe spec.
     */
    public function create_initiate_payload($merchantOrderId, $amount, $callbackUrl, $customer = array())
    {
        $payload = array(
            'merchantId' => $this->merchant_id,
            'merchantOrderId' => (string)$merchantOrderId,
            'amount' => (int)$amount, // in paise/ paisa? adjust as needed
            'callbackUrl' => $callbackUrl,
            'customer' => $customer
        );

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $signature = $this->sign_payload($json);

        return array('payload' => $payload, 'json' => $json, 'signature' => $signature);
    }

    public function sign_payload($payloadJson)
    {
        // Default to HMAC-SHA256; change if PhonePe requires different scheme
        $sig = hash_hmac('sha256', $payloadJson, $this->merchant_key, true);
        return base64_encode($sig);
    }

    public function verify_signature($payloadJson, $signature)
    {
        $calc = $this->sign_payload($payloadJson);
        return hash_equals($calc, $signature);
    }

    /**
     * Send HTTP request to PhonePe endpoint. Caller should provide path like '/pg/v1/pay'.
     */
    public function send_request($path, $method = 'POST', $payloadJson = null, $extraHeaders = array())
    {
        $url = rtrim($this->get_base_url(), '/') . $path;

        $ch = curl_init();
        $headers = array('Content-Type: application/json');
        if ($payloadJson !== null) {
            $headers[] = 'Content-Length: ' . strlen($payloadJson);
            // include signature header
            $headers[] = $this->signature_header . ': ' . $this->sign_payload($payloadJson);
        }
        if (!empty($extraHeaders)) {
            $headers = array_merge($headers, $extraHeaders);
        }

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($payloadJson !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $payloadJson);
        }

        $resp = curl_exec($ch);
        $err = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return array('http_code' => $code, 'response' => $resp, 'error' => $err);
    }
}
