# PhonePe Integration (scaffold)

This project contains a minimal PhonePe integration scaffold. It provides server-side API endpoints to initiate payments, receive callbacks, and verify local transactions.

Files added
- `application/config/phonepe.php` — configuration placeholders (set your merchant id/key and endpoints).
- `application/libraries/Phonepe_lib.php` — signing and HTTP helper (uses HMAC-SHA256 by default).
- `application/models/Phonepe_model.php` — simple DB-backed transaction store (creates `phonepe_transactions` table if missing).
- `application/controllers/Phonepe.php` — controller with endpoints:
  - `POST /api/phonepe/initiate` — create a payment payload (returns payload+signature).
  - `POST /api/phonepe/callback` — webhook endpoint; verifies signature and updates transaction status.
  - `GET  /api/phonepe/verify/{merchantOrderId}` — lookup local transaction.

Quick setup
1. Edit `application/config/phonepe.php` and set `phonepe_merchant_id` and `phonepe_merchant_key` and update `phonepe_base_urls` if your integration requires different endpoints.
2. Ensure your database is configured in `application/config/database.php` and web server can access MySQL.

Testing
- Initiate (example):

```bash
curl -X POST 'http://localhost/jeevankajal/index.php/api/phonepe/initiate' \
  -H 'Content-Type: application/json' \
  -d '{"amount":10000, "customer":{"name":"John","email":"john@example.com","phone":"9999999999"}}'
```

- Callback (simulate PhonePe):

```bash
PAYLOAD='{"merchantOrderId":"ORDER123","status":"SUCCESS"}'
SIGN=$(php -r "echo base64_encode(hash_hmac('sha256', '$PAYLOAD', 'YOUR_MERCHANT_KEY', true));")
curl -X POST 'http://localhost/jeevankajal/index.php/api/phonepe/callback' \
  -H 'Content-Type: application/json' \
  -H 'X-PHONEPE-SIGNATURE: '$SIGN \
  -d "$PAYLOAD"
```

Notes
- The real PhonePe API may use a different signing/verification mechanism or headers. Adjust `Phonepe_lib::sign_payload` and header names accordingly to match PhonePe's official docs.
- This scaffold does not call remote PhonePe endpoints automatically; you can use `Phonepe_lib::send_request()` to forward requests from the server.
