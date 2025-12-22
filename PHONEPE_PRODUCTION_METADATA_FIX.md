# PhonePe Production MetaInfo Issue - Solution

## Problem Description

PhonePe API behaves differently between sandbox/development and production environments:

### Sandbox/Development Environment
- **Status Check Response**: Returns `metaInfo` object with custom data
- Example:
```json
{
  "orderId": "OMO123",
  "state": "COMPLETED",
  "metaInfo": {
    "user_id": "USER123",
    "username": "Guest",
    "phone": "9893758628",
    "account_type": "basic"
  }
}
```

### Production Environment
- **Status Check Response**: Does NOT return `metaInfo` object
- Example:
```json
{
  "orderId": "OMO123",
  "state": "COMPLETED",
  "metaInfo": {}  // Empty or not present
}
```

This causes issues when trying to retrieve customer information (phone number, user ID, plan details) after payment completion in production.

---

## Solution Implemented

Since we cannot rely on PhonePe API to return our custom metadata in production, we store it in our own database and retrieve it when needed.

### 1. Database Schema Changes

Added columns to `phonepe_transactions` table:
- `user_id` - Customer user ID
- `username` - Customer name
- `account_type` - Account/subscription type
- `plan_id` - Selected plan identifier

Run the migration:
```bash
mysql -u root -p jeevankajal < database_migration_phonepe_metadata.sql
```

### 2. Code Changes

#### A. Model Layer (`Phonepe_model.php`)
- Updated `create_table_if_not_exists()` to include new metadata columns
- Updated `insert_transaction()` to store user_id, username, account_type, plan_id

#### B. Controller Layer (`Phonepe.php`)
**During Payment Initiation:**
```php
// Store customer metadata in database
$metaPayload = array(
    'user_number' => $userNumber,
    'user_id' => isset($customer['userId']) ? $customer['userId'] : 'USER' . time(),
    'username' => isset($customer['name']) ? $customer['name'] : 'Guest',
    'account_type' => isset($customer['accountType']) ? $customer['accountType'] : 'basic',
    'plan_id' => isset($input['planId']) ? $input['planId'] : null
);
$this->Phonepe_model->insert_transaction($merchantOrderId, $amount, $metaPayload, ...);
```

**During Callback (Status Check):**
```php
// Get stored transaction data from database
$storedTransaction = $this->Phonepe_model->get_transaction_by_orderid($txnid);

// Use stored metadata if not present in API response (production behavior)
$userNumber = isset($orderData['metaInfo']['phone']) 
    ? $orderData['metaInfo']['phone'] 
    : ($storedTransaction['user_number'] ?? null);

$planId = isset($orderData['metaInfo']['plan_id']) 
    ? $orderData['metaInfo']['plan_id'] 
    : ($storedTransaction['plan_id'] ?? null);
```

#### C. Frontend Layer (`user-plans.php`)
Updated payment payload to include planId:
```javascript
const payload = {
    merchantOrderId: mOrder.textContent,
    amount: current.amount,
    planId: current.planId,  // Added
    customer: {
        name: 'Guest',
        mobile: mobile
    }
};
```

---

## Testing Checklist

### Sandbox/Development
- [ ] Payment initiation works
- [ ] Callback receives metaInfo from API
- [ ] User creation/plan extension works
- [ ] Database stores metadata correctly

### Production
- [ ] Payment initiation works
- [ ] Callback does NOT receive metaInfo from API (expected)
- [ ] Metadata retrieved from database successfully
- [ ] User creation/plan extension works
- [ ] Database stores metadata correctly

---

## Benefits of This Approach

1. **Environment Agnostic**: Works in both sandbox and production
2. **Reliable**: Don't depend on API behavior that differs between environments
3. **Auditable**: All payment metadata stored in database for tracking
4. **Scalable**: Easy to add more custom metadata fields in future
5. **Fallback**: Code tries API first, falls back to database

---

## Important Notes

1. Always store customer metadata during payment initiation
2. Always retrieve from database during callback as fallback
3. This pattern should be used for ANY custom data you need to preserve through the payment flow
4. PhonePe documentation doesn't clearly mention this production limitation
5. This is a common issue that affects all PhonePe integrations

---

## Related Files

- `application/models/Phonepe_model.php`
- `application/controllers/Phonepe.php`
- `application/libraries/Phonepe_lib.php`
- `application/views/user/user-plans.php`
- `database_migration_phonepe_metadata.sql`
