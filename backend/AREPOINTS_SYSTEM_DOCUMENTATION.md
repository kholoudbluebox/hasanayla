# AREPoints System Documentation

## Overview

The AREPoints system is a customer rewards program that allows customers to earn points through purchases and redeem them for real cash.

---

## Points Calculation Rules

### 1. Who Gets Points?
- **Only Customers** - `user_type_id = 3`
- Employees and administrators do not receive points

### 2. When Are Points Added?
- **Only on approved and paid orders**
- Points are added automatically after:
  - ✅ Successful payment
  - ✅ Order approval (status = 1)
  - ✅ `payment_method_id` exists (order is paid)

### 3. Calculation Method
- **1 JOD = 1 AREPoint**
- **Decimal values are ignored**
  - Example: 6.5 JOD → 6 points
  - Example: 10.99 JOD → 10 points

### 4. Maximum Points Limit
- **Maximum: 1000 points per user**
- If the balance reaches 1000 points, no additional points are added until points are used

### 5. Points Deduction
- When an order that was **approved and paid** is cancelled:
  - Points added for that order are automatically deducted
  - Example: If an order was 50 JOD and 50 points were added, then the order is cancelled → 50 points are deducted

---

## Database Structure

### `users` Table
A new column has been added:
```sql
points_balance INT(11) UNSIGNED DEFAULT 0
```

### `points_redemption_history` Table
A new table to store redemption requests:
```sql
- id: Request ID
- client_id: Customer ID
- redeemed_points: Points redeemed
- cash_value: Cash value (JOD)
- redemption_date: Redemption date
- status: Status (pending, approved, completed, cancelled)
- qr_code_data: QR Code data
- transaction_id: Transaction ID
- created_at: Creation date
- updated_at: Update date
```

---

## Available APIs

### 1. Fetch Points
**Endpoint:** `backend/api/points_fetch_api.php`  
**Method:** POST  
**Parameters:**
```json
{
  "client_id": 123
}
```

**Response:**
```json
{
  "status": "success",
  "data": {
    "total_points": 160,
    "withdrawable_points": 100,
    "withdrawable_cash": "5.00",
    "conversion_rate": "100 points = 5 JOD",
    "minimum_withdrawal": 100
  }
}
```

### 2. Redeem Points Request
**Endpoint:** `backend/api/points_redeem_api.php`  
**Method:** POST  
**Parameters:**
```json
{
  "client_id": 123,
  "points": 100
}
```

**Rules:**
- Minimum: 100 points
- Must be a multiple of 100 (100, 200, 300, ...)
- Values like 150, 160, etc. are not allowed

**Response:**
```json
{
  "status": "success",
  "message": "Redemption request created successfully.",
  "data": {
    "redemption_id": 1,
    "points_redeemed": 100,
    "cash_value": "5.00",
    "qr_url": "backend/api/points_redeem_qr_api.php?...",
    "qr_image_url": "https://api.qrserver.com/v1/create-qr-code/...",
    "new_balance": 60
  }
}
```

**What Happens When Requested:**
1. A record is created in `points_redemption_history`
2. A QR Code is automatically generated
3. A message is sent in the conversation with the QR Code
4. Points are **NOT deducted** until the QR Code is scanned

### 3. QR Code Redemption
**Endpoint:** `backend/api/points_redeem_qr_api.php`  
**Method:** GET or POST  
**Parameters:**
```
?redemption_id=1&client_id=123&points=100&date=2024-01-01
```

**What Happens When Scanned:**
1. Request validation
2. Deduct points from customer balance
3. Update request status to `completed`
4. Send automatic confirmation message to customer:
   ```
   The amount (5.00 JOD) has been transferred successfully.
   100 AREPoints have been deducted from your balance.
   New balance: 60 AREPoints
   ```

**Response:**
```json
{
  "status": "success",
  "message": "Redemption processed successfully.",
  "data": {
    "redemption_id": 1,
    "points_deducted": 100,
    "cash_value": "5.00",
    "new_balance": 60,
    "confirmation_sent": true
  }
}
```

---

## User Interface

### 1. Points Badge
- Appears in the Header for logged-in users only
- Displays total points: `160 AREPoints`
- On click: Opens the Points Modal

### 2. Points Modal
Displays:
- **Total Points:** 160 AREPoints
- **Withdrawable Points:** 100 AREPoints
- **Cash Value:** 5 JOD
- **"Send Redemption Request" button**

### 3. Automatic Updates
- Points are automatically updated every 30 seconds
- Points are updated after:
  - Completing a new order
  - Cancelling an order
  - Redeeming points

---

## Workflow

### Scenario 1: Purchase and Pay Order
```
1. Customer purchases products worth 50 JOD
2. Payment is successful
3. Order is approved (status = 1)
4. System automatically adds: 50 AREPoints
5. New balance appears in the points badge
```

### Scenario 2: Redemption Request
```
1. Customer has 160 points
2. Opens Points Modal
3. Sees: 100 withdrawable points = 5 JOD
4. Clicks "Send Redemption Request"
5. QR Code is generated and sent in conversation
6. Points are NOT deducted yet (status = pending)
```

### Scenario 3: Scan QR Code
```
1. Employee/Admin scans QR Code
2. System validates the request
3. Deducts 100 points from customer balance
4. Updates status to completed
5. Sends confirmation message to customer
6. New balance: 60 points
```

### Scenario 4: Cancel Order
```
1. Order worth 30 JOD was paid and approved
2. 30 points were added to customer
3. Order is cancelled (status = 5)
4. System automatically deducts: 30 points
5. Balance returns to what it was before the order
```

---

## Helper Functions

### `addPointsAfterPayment($client_id, $order_total, $order_id)`
**Location:** `backend/includes/functions.php`

**Function:**
- Adds points after successful payment
- Verifies that user is a customer
- Checks maximum limit (1000 points)
- Ignores decimal values

**Example:**
```php
$result = addPointsAfterPayment(123, 50.99, 456);
// Returns: ['success' => true, 'points_added' => 50, 'new_balance' => 150]
```

### `deductPoints($client_id, $points_to_deduct, $order_id)`
**Location:** `backend/includes/functions.php`

**Function:**
- Deducts points from user balance
- Used when an order is cancelled

**Example:**
```php
$result = deductPoints(123, 30, 456);
// Returns: ['success' => true, 'points_deducted' => 30, 'new_balance' => 120]
```

---

## Integration Points

### 1. `order_payment_return_api.php`
- Calls `addPointsAfterPayment()` after successful order creation
- Only if `payment_method_id` exists and `status = 1`

### 2. `orders_status_api.php`
- When status changes to `1` (approved) with `payment_method_id`:
  - Calls `addPointsAfterPayment()`
- When status changes to `5` (cancelled):
  - Calls `deductPoints()` if the order was approved and paid

### 3. `header.php`
- JavaScript to manage points badge and Modal
- Automatically fetch points
- Send redemption requests

---

## Practical Examples

### Example 1: Order worth 25.50 JOD
```
Payment: Successful ✅
Approved: Yes ✅
Points Added: 25 points (25.50 → 25)
Balance Before: 100 points
Balance After: 125 points
```

### Example 2: Order worth 1000 JOD
```
Payment: Successful ✅
Approved: Yes ✅
Points Added: 1000 points
Balance Before: 0 points
Balance After: 1000 points (Maximum limit)
```

### Example 3: Order worth 50 JOD with 950 points balance
```
Payment: Successful ✅
Approved: Yes ✅
Points Added: 50 points
Balance Before: 950 points
Balance After: 1000 points (Maximum limit, no more added)
```

### Example 4: Redeem 100 points
```
Current Balance: 160 points
Withdrawable Points: 100 points (160 ÷ 100 = 1.6 → 1 × 100 = 100)
Cash Value: 5 JOD (100 ÷ 100 × 5)
After Redemption: 60 points
```

---

## Common Issues

### 1. Points Not Added
**Check:**
- ✅ User is a customer (`user_type_id = 3`)
- ✅ Order is paid (`payment_method_id` exists)
- ✅ Order is approved (`status = 1`)
- ✅ Balance is less than 1000 points

### 2. QR Code Not Working
**Check:**
- ✅ `redemption_id` is correct
- ✅ `client_id` matches the user
- ✅ `points` matches the points in the record
- ✅ Status is not `completed` already

### 3. Points Not Deducted on Cancellation
**Check:**
- ✅ Order was approved (`status = 1`)
- ✅ Order was paid (`payment_method_id` exists)
- ✅ Status changed to `5` (cancelled)

---

## Important Notes

1. **Points are only added for customers:** Employees and administrators do not receive points
2. **Points are only added for paid orders:** Unpaid orders do not add points
3. **Maximum 1000 points:** This limit cannot be exceeded
4. **Minimum redemption 100 points:** Must be a multiple of 100
5. **QR Code is required:** Points cannot be redeemed without scanning the QR Code
6. **Automatic updates:** Points are automatically updated every 30 seconds in the interface

---

## Technical Support

If you encounter any issues:
1. Check PHP `error_log`
2. Check browser console (F12)
3. Check database directly
4. Ensure SQL migration was run correctly

---

## Future Enhancements

Suggested improvements:
- [ ] Add points history page
- [ ] Add notifications when points are added/deducted
- [ ] Add points reports
- [ ] Add additional points system (e.g., loyalty points)
- [ ] Add points system for special offers

---

**Last Updated:** 2025 
**Version:** 1.0
