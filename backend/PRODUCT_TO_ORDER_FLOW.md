# Product to Order Message Flow Documentation

## Overview
This document explains how a `message_type` changes from `product` to `order` when a client places an order from `product-details.php` and the admin reviews and approves it.

## Current Flow Analysis

### Step 1: Client Places Order (product-details.php)
**File:** `product-details.php`  
**Action:** Client clicks "Order Now" button

1. Client data is collected:
   - `client_id`: Logged-in user ID from localStorage
   - `category_id`: Product's main category ID
   - `message_type`: `'product'`
   - `message`: JSON string containing product data
   - `sender_id`: `client_id` (logged-in user)
   - `created_by`: `client_id`

2. API Call: `backend/api/conversation_reply_mobile_api.php`
   - Creates a new conversation (if doesn't exist)
   - Inserts a new `conversation_replies` record with:
     - `message_type = 'product'`
     - `message = JSON(product data)`
     - `sender_id = client_id`
     - `order_status = 0` (pending)

**Result:** A message with `message_type = 'product'` is created in `conversation_replies` table.

---

### Step 2: Admin Reviews Product Request
**File:** `chat.php`  
**Display:** The product message is displayed as a product card with product details.

**Current Status:**
- `message_type = 'product'`
- `order_status = 0` (pending)
- Message shows product information (name, image, price, options)

---

### Step 3: Admin Creates Order (Missing Step - Not Currently Implemented)
**Expected Flow (but NOT currently implemented):**

When admin reviews the product request and decides to create an order, the system should:

1. **Create Order in `orders` table:**
   - API: `backend/api/orders_insert_api.php`
   - Creates order record with status_id = 6 (pending)

2. **Create Order Message in `conversation_replies`:**
   - Should create a NEW message with:
     - `message_type = 'order'`
     - `message = JSON(order data with order_id)`
     - `sender_id = user_id` (admin/employee who created the order)
     - `order_status = 0` (pending, waiting for client approval)

**Current Issue:** 
- `orders_insert_api.php` does NOT create a conversation_replies message
- The product message remains as `message_type = 'product'`
- There is NO automatic conversion from `product` to `order`

---

### Step 4: Client Accepts/Rejects Order
**File:** `chat.php`  
**Action:** Client clicks "Accept" or "Reject" button on order message

1. API Call: `backend/api/conversation_reply_update_mobile_api.php`
   - Updates `order_status` in `conversation_replies`:
     - `order_status = 1` (approved) or `order_status = 2` (rejected)
   - Updates `message` JSON to include `order_id` if approved
   - **Note:** Does NOT change `message_type` from `product` to `order`

2. If approved, payment method is selected:
   - Cash (id=1): Order status updated to 1 (approved)
   - Visa/Apple Pay (id=2/3): Order status updated to 6 (pending payment)

---

## Current Implementation Gaps

### Gap 1: No Automatic Conversion
**Problem:** When admin creates an order from a product request, the system does NOT:
- Convert the `product` message to `order` message
- Create a new `order` message in conversation_replies
- Link the order to the conversation

**Current Behavior:**
- Product message remains as `message_type = 'product'`
- Order is created in `orders` table
- No order message appears in conversation

### Gap 2: Missing Order Message Creation
**Problem:** `orders_insert_api.php` does NOT create a conversation_replies message with `message_type = 'order'`.

**Expected Behavior:**
When an order is created, the system should:
1. Create order in `orders` table ✅ (Currently implemented)
2. Create order message in `conversation_replies` ❌ (NOT implemented)
3. Convert product message or create new order message ❌ (NOT implemented)

---

## How It Should Work (Recommended Flow)

### Option 1: Convert Product Message to Order Message
When admin creates order from product request:

1. Update existing product message:
   ```sql
   UPDATE conversation_replies 
   SET 
       message_type = 'order',
       message = '{"order_id":"123","total":"50.00",...}',
       order_status = 0
   WHERE id = [product_message_id]
   ```

### Option 2: Create New Order Message (Recommended)
When admin creates order from product request:

1. Keep product message as-is (for history)
2. Create new order message:
   ```sql
   INSERT INTO conversation_replies 
   (conversation_id, sender_id, created_by, message_type, message, order_status)
   VALUES 
   ([conversation_id], [admin_user_id], [admin_user_id], 'order', 
    '{"order_id":"123","total":"50.00",...}', 0)
   ```

---

## APIs Involved

### 1. `conversation_reply_mobile_api.php`
- **Purpose:** Creates product message when client orders from product-details.php
- **Creates:** Message with `message_type = 'product'`
- **Does NOT:** Convert to order message

### 2. `orders_insert_api.php`
- **Purpose:** Creates order in `orders` table
- **Creates:** Order record
- **Does NOT:** Create order message in conversation_replies
- **Missing:** Should create order message with `message_type = 'order'`

### 3. `conversation_reply_update_mobile_api.php`
- **Purpose:** Updates order_status when client accepts/rejects
- **Updates:** `order_status` field (0, 1, or 2)
- **Does NOT:** Change `message_type` from `product` to `order`

### 4. `orders_status_api.php`
- **Purpose:** Updates order status in `orders` table
- **Updates:** Order status_id
- **Does NOT:** Handle message_type conversion

---

## Summary

**Current State:**
- ✅ Client can place product order → Creates `product` message
- ✅ Admin can create order → Creates order in `orders` table
- ❌ Order message is NOT created in conversation_replies
- ❌ Product message is NOT converted to order message
- ✅ Client can accept/reject order → Updates `order_status` only

**Missing Implementation:**
- When admin creates order from product request, system should:
  1. Create order message with `message_type = 'order'` in conversation_replies
  2. Link the order_id to the message
  3. Set `order_status = 0` for client approval

**Recommendation:**
Add functionality to `orders_insert_api.php` or create a new API endpoint that:
1. Creates order in `orders` table (already done)
2. Creates order message in `conversation_replies` with `message_type = 'order'`
3. Optionally converts or links to the original product message

