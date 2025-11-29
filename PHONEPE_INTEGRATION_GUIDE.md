# PhonePe Integration Guide

## Current Status
✅ Integration is complete and working with UAT (test) credentials  
❌ Need real PG credentials to process actual payments

## What You Have (SDK Credentials)
From your PhonePe dashboard API Keys section:
- **Client ID**: `M2248NJIV0LT5_2511231752`
- **Client Secret**: `YWQzYmQyNDYtODFkMy00NmEyLTg4ZDktYmYzODIzY2E0ZGNi`
- **Client Version**: (number shown in dashboard)

These are for the **PhonePe PHP SDK** (if you install it via composer).

## What You Need (PG API Credentials)
For direct API integration (what we built), you need:
- ✅ **Merchant ID**: Same as Client ID → `M2248NJIV0LT5_2511231752`
- ❌ **Salt Key**: Separate key for X-VERIFY signature (NOT client_secret)
- ❌ **Salt Index**: Usually `1` or `2`

## How to Get Salt Key

### Method 1: PhonePe Dashboard
1. Log in to [PhonePe Business Dashboard](https://business.phonepe.com/)
2. Navigate to **Developers** → **API Credentials** → **Payment Gateway**
3. Look for section titled **"PG Credentials"** or **"Integration Keys"**
4. You should see:
   - Merchant ID
   - **Salt Key** (UUID format like `099eb0cd-02cf-4e2a-8aca-3e6c6aff0399`)
   - **Salt Index** (number)

### Method 2: Contact PhonePe Support
If you don't see Salt Key in your dashboard:

**Email**: merchantcare@phonepe.com  
**Subject**: Request for Payment Gateway Salt Key  
**Body**:
```
Hi PhonePe Team,

I need the Salt Key and Salt Index for my Payment Gateway integration.

Merchant ID: M2248NJIV0LT5_2511231752
Business Name: [Your Business Name]
Registered Email: [Your Email]
Registered Phone: [Your Phone]

Currently, I only have Client ID and Client Secret from the API Keys section, but I need the PG-specific Salt Key for X-VERIFY signature generation.

Please provide:
1. Salt Key (for sandbox/preprod environment)
2. Salt Index
3. Confirmation of correct API endpoints

Thank you!
```

## Current Configuration (Using UAT Test Credentials)

File: `application/config/phonepe.php`

```php
// TEMPORARY - Using PhonePe UAT test merchant
$config['phonepe_merchant_id'] = 'PGTESTPAYUAT';
$config['phonepe_salt_key']    = '099eb0cd-02cf-4e2a-8aca-3e6c6aff0399';
$config['phonepe_salt_index']  = '1';
```

**These UAT credentials work for testing the integration flow**, but transactions are simulated and won't process real money.

## Once You Get Real Salt Key

Update `application/config/phonepe.php`:

```php
// YOUR REAL CREDENTIALS
$config['phonepe_merchant_id'] = 'M2248NJIV0LT5_2511231752'; // Your merchant ID
$config['phonepe_salt_key']    = 'YOUR_REAL_SALT_KEY_HERE';  // From PhonePe support/dashboard
$config['phonepe_salt_index']  = '1';                        // From PhonePe (usually 1)
```

## Testing the Integration

### With UAT Credentials (Current Setup)
1. Go to: http://localhost/jeevankajal/plans
2. Click any plan's "Buy Now" button
3. You should be redirected to PhonePe's test payment page
4. Use test UPI ID: `success@ybl` (simulates successful payment)
5. Complete the flow and verify callback

### Test UPI IDs for UAT:
- `success@ybl` → Payment Success
- `failure@ybl` → Payment Failure  
- `pending@ybl` → Payment Pending

### With Your Real Credentials
Once updated with real salt key:
1. Change `phonepe_env` to `'production'` in config
2. Test with small amount (₹1 or ₹2)
3. Use your real UPI ID
4. Verify money reaches your account

## Integration Architecture

### Files Modified/Created:
1. **Config**: `application/config/phonepe.php`
   - Stores credentials and endpoints
   
2. **Library**: `application/libraries/Phonepe_lib.php`
   - Builds payload (JSON → base64)
   - Generates X-VERIFY signature
   - Sends HTTP requests to PhonePe
   
3. **Model**: `application/models/Phonepe_model.php`
   - Saves transactions to database
   - Updates status and stores instrument URL
   
4. **Controller**: `application/controllers/Phonepe.php`
   - `/api/phonepe/initiate` - Creates payment
   - `/api/phonepe/callback` - Receives PhonePe response
   - `/api/phonepe/status/{id}` - Checks payment status
   
5. **View**: `application/views/user/user-plans.php`
   - Displays plans with pricing
   - Initiates payment on click
   - Auto-redirects to PhonePe payment page

### Payment Flow:
```
User clicks "Buy Now"
    ↓
POST /api/phonepe/initiate (amount, merchantOrderId)
    ↓
Library builds payload + X-VERIFY signature
    ↓
HTTP POST to PhonePe API
    ↓
PhonePe returns instrumentUrl (redirect URL)
    ↓
Frontend auto-redirects user to PhonePe payment page
    ↓
User completes payment on PhonePe
    ↓
PhonePe calls /api/phonepe/callback (webhook)
    ↓
We verify signature and update transaction status
    ↓
User redirected back to our site
```

## Next Steps

1. **Get Salt Key** from PhonePe (via dashboard or support)
2. **Update config** with real credentials
3. **Test with UAT** first (already working)
4. **Test with real credentials** using small amount
5. **Go live** once everything works

## Security Checklist

Before going live:
- [ ] Never commit salt key to git (use environment variables in production)
- [ ] Enable SSL verification in `Phonepe_lib.php`:
  ```php
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
  ```
- [ ] Remove debug output from controller
- [ ] Set proper error logging (don't expose errors to users)
- [ ] Test callback URL is publicly accessible (PhonePe must reach it)
- [ ] Verify webhook signature properly
- [ ] Add rate limiting on payment initiation
- [ ] Add CSRF protection

## Support Resources

- **PhonePe Docs**: https://developer.phonepe.com/payment-gateway
- **Merchant Support**: merchantcare@phonepe.com
- **Developer Forum**: https://www.phonepe.com/contact-us/
- **UAT Sandbox Guide**: https://developer.phonepe.com/payment-gateway/uat-testing-go-live/uat-sandbox

## Troubleshooting

### Error: "KEY_NOT_CONFIGURED"
- **Cause**: Salt key not recognized by PhonePe
- **Fix**: Get real salt key from PhonePe support

### Error: Empty API response
- **Check**: Network connectivity, base URL, SSL certificates
- **Debug**: Check `application/logs/log-*.php` for cURL errors

### Redirect not happening
- **Check**: Response includes `instrumentUrl`
- **Debug**: Enable browser console, check `/api/phonepe/initiate` response

### Callback not received
- **Check**: Callback URL must be publicly accessible (not localhost)
- **Fix**: Use ngrok or deploy to server for testing callbacks

## Contact for Help

If you need help:
1. Check logs: `application/logs/log-YYYY-MM-DD.php`
2. Test with UAT credentials first
3. Share the error/response with PhonePe support
4. Include merchant ID and transaction ID in support requests
