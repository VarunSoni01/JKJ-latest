<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| PhonePe integration config
| Replace placeholders with real merchant credentials and endpoints.
| The signing/verification algorithm here uses HMAC-SHA256 by default.
| Adjust the implementation in `Phonepe_lib` if PhonePe requires a different scheme.
*/

// Environment & credentials
// $config['phonepe_env'] = 'production'; // sandbox|production
$config['phonepe_env'] = 'sandbox'; // sandbox|production

// Your PhonePe credentials - Using production credentials for testing (as per working example)
// $config['phonepe_client_id'] = 'SU2504251905004295395371'; // Production Client ID from working code
// $config['phonepe_client_secret'] = '2a1e1926-8d1a-49a4-a3c2-f157b7ea4e55'; // Production Client Secret from working code
$config['phonepe_client_id'] = 'M2248NJIV0LT5_2511231752'; // Production Client ID from working code
// $config['phonepe_client_secret'] = 'ad3bd246-81d3-46a2-88d9-bf3823ca4dcb'; // Production Client Secret from working code
$config['phonepe_client_secret'] = 'YWQzYmQyNDYtODFkMy00NmEyLTg4ZDktYmYzODIzY2E0ZGNi'; // Production Client Secret from working code
$config['phonepe_client_version'] = '1'; // Client Version

// API URLs - Checkout API (OAuth-based)
$config['phonepe_token_urls'] = array(
    'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox/v1/oauth/token',
    'production' => 'https://api.phonepe.com/apis/identity-manager/v1/oauth/token'
);

$config['phonepe_checkout_urls'] = array(
    'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox/checkout/v2/pay',
    'production' => 'https://api.phonepe.com/apis/pg/checkout/v2/pay'
);

$config['phonepe_verify_urls'] = array(
    'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox/v1/status',
    'production' => 'https://api.phonepe.com/apis/hermes/v1/status'
);
