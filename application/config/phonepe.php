<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| PhonePe integration config
| Replace placeholders with real merchant credentials and endpoints.
| The signing/verification algorithm here uses HMAC-SHA256 by default.
| Adjust the implementation in `Phonepe_lib` if PhonePe requires a different scheme.
*/

// Environment & credentials (TEST values; replace with production credentials before go-live)
$config['phonepe_env'] = 'sandbox'; // sandbox|production
$config['phonepe_merchant_id'] = 'PGTESTPAYUAT'; // TEST merchant id
$config['phonepe_merchant_key'] = 'YWQzYmQyNDYtODFkMy00NmEyLTg4ZDktYmYzODIzY2E0ZGNi'; // TEST secret used for signing

/*
| Base URLs: confirm with official PhonePe docs. These may differ.
| Common patterns (example only):
|   Sandbox: https://api-preprod.phonepe.com/apis/merchant-simulator
|   Production: https://api.phonepe.com/apis/merchant
| Update below when you have verified endpoints.
*/
$config['phonepe_base_urls'] = array(
    'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox', // PhonePe preprod/sandbox endpoint
    'production' => 'https://api.phonepe.com/apis/hermes'          // PhonePe production host
);

// API paths (placeholders). Adjust to real PhonePe endpoints if they differ.
$config['phonepe_initiate_path'] = '/pg/v1/pay';     // initiate payment
$config['phonepe_verify_path']  = '/pg/v1/status';  // status/verify

// Signature header used for HMAC or X-VERIFY style. Adjust if PhonePe requires different naming.
$config['phonepe_signature_header'] = 'X-PHONEPE-SIGNATURE';

// Salt credentials for X-VERIFY header (PhonePe preprod/prod spec). Replace with real values.
$config['phonepe_salt_key']   = '099eb0cd-02cf-4e2a-8aca-3e6c6aff0399'; //Test Salt Key
$config['phonepe_salt_index'] = '1';

/*
| Implementation notes:
| 1. Amount conversion: library auto-converts rupees (<1000) to paise.
| 2. Signature: current placeholder is base64(HMAC_SHA256(payloadJson, merchant_key)).
|    Replace with official formula if PhonePe requires path + salt concatenation or additional hashing.
| 3. Redirect URL: controller extracts instrumentResponse.redirectInfo.url when present.
| 4. Status polling: /status endpoint appended with merchantId & merchantOrderId query parameters.
| 5. SECURITY: never log merchant_key; only log merchant_id & environment.
*/
