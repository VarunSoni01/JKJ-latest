<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| PhonePe integration config
| Replace placeholders with real merchant credentials and endpoints.
| The signing/verification algorithm here uses HMAC-SHA256 by default.
| Adjust the implementation in `Phonepe_lib` if PhonePe requires a different scheme.
*/

$config['phonepe_env'] = 'sandbox'; // sandbox|production
$config['phonepe_merchant_id'] = 'YOUR_MERCHANT_ID';
$config['phonepe_merchant_key'] = 'YOUR_MERCHANT_KEY'; // secret used for signing
$config['phonepe_base_urls'] = array(
    'sandbox' => 'https://sandbox-static.phonepe.com',
    'production' => 'https://api.phonepe.com'
);

$config['phonepe_initiate_path'] = '/pg/v1/pay'; // placeholder
$config['phonepe_verify_path'] = '/pg/v1/status'; // placeholder

$config['phonepe_signature_header'] = 'X-PHONEPE-SIGNATURE';

return $config;
