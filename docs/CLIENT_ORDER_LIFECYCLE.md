# client_order Lifecycle – Technical Documentation

This document describes the **client_order** lifecycle as implemented in `chat.php` and related backend APIs. It covers creation, acceptance/rejection, payment method selection, and all involved APIs and database tables.

---

## Section 1: Order Creation Flow

### How client_order is created

1. **Client action**  
   The client opens the "Client Order" modal in chat, fills customer info (name, phone, address, order date), adds one or more products from the **product catalog** (Select2), optional notes and attachments, and submits.

2. **Category-specific UI (same rules as staff "Create order" in chat)**  
   - **Farm (category_id = 3):** Only one product line; **reservation date** and **period** are required. The client uses `#clientFarmReservationDate` / `#clientFarmPeriodSelect` (calendar + slot rules match `orders_insert_api.php`).  
   - **Parties / children products** (product `main_category_id` 2 or 5): **Quantity** is required; line total uses **price × quantity**; `total` is the sum of line totals.  
   - Other categories: quantity defaults to 1; line total is the unit price.

3. **Frontend (chat.php)**  
   - `submitClientOrder()` builds:
     - `client_id`, `category_id`, `phone`, `address`, `order_date`, `total`
     - For farm: `period`, `period_date` (POST fields)
     - `order_details`: JSON array per line of `{ product_id, product_name_custom, price, quantity, note, main_category_id? }`
     - `attachment[productIndex][fileIndex]`: multiple files per product (multipart)
   - Sends a single **POST** request to `client_order_insert_api.php` with `FormData` (no `order_id` at this stage).

4. **Backend (client_order_insert_api.php)**  
   - For **category_id = 3**, validates `period` / `period_date` and **farm slot availability** (same `farm_booking_allowed` rules as `orders_insert_api.php`).
   - Resolves or creates the **conversation** for `(client_id, category_id)`.
   - Builds an **order payload** (JSON) with `client_id`, `category_id`, `phone`, `address`, `order_date`, `total`, optional `period` / `period_date`, and `products[]` (each product includes `quantity` and may have `attachments[]` after upload).
   - Inserts **orders** and **order_details** (including `quantity` on each detail row).
   - Uploads attachment files to `../uploads/` with names like `client_order_<uniqid>_<time>_<fileIndex>.<ext>`.
   - Inserts one row into **conversation_replies** with:
     - `message_type = 'client_order'`
     - `message` = JSON of the order (includes `order_id`, `serial`, QR fields after the order row is created)
     - `order_status = 0` (pending)
   - Sets `conversations.replied = 0` and sends mobile notifications to admins/employees (and optionally by category `notify_admin`).

### Validation rules (creation)

- **Required:** `client_id`, `category_id`, `phone`, `address`, `order_date`, `total > 0`, non-empty `order_details`.
- **Client:** Must exist and have `user_type_id = 3`.
- **Products:** Each detail should include `product_id` (from catalog), `price`, `note`, and `quantity` (integer ≥ 1; required semantics for parties/children lines on the client UI). Optional `main_category_id` is passed for display consistency. Attachments are optional per product.

### Database tables used (creation)

| Table                 | Operation | Relevant columns / usage |
|-----------------------|-----------|---------------------------|
| `users`               | SELECT    | Validate client `id`, `user_type_id = 3` |
| `conversations`       | SELECT/INSERT | Get or create by `(client_id, category_id)`; then UPDATE `replied = 0` |
| `conversation_replies`| INSERT    | `conversation_id`, `sender_id`, `created_by`, `message_type='client_order'`, `message` (JSON), `order_status=0` |
| `categories`          | SELECT    | Category name for notifications; `notify_admin` for admin push |
| File system           | Write     | `backend/uploads/` for attachment files |

---

## Section 2: Order Acceptance & Rejection

### How the user accepts or rejects the order

- **Accept (approve)**  
  - Only for **client_order** (before it becomes an order).  
  - Admin/employee clicks **Approve** on the client_order message.  
  - Frontend calls `client_order_approve_api.php` (see Section 4). That API creates the `orders` row, updates the reply to `message_type = 'order'` and `order_status = 0`, and the client then sees **Choose payment method** (client_order is “accepted” by admin; client still has to choose payment).

- **Reject**  
  - **From client_order (admin/employee rejects):**  
    - Admin/employee clicks **Reject** → Rejection modal opens → user enters reason → **Reject Order**.  
    - Frontend calls `conversation_reply_update_mobile_api.php` with `order_status = 2`, `reject_reason`, `message_type = 'order'` (or the reply is still `client_order`; backend treats both).  
    - Backend updates only **conversation_replies**: `order_status = 2`, `reject_reason = <text>`. No row in `orders` exists yet.  
  - **From order (client rejects after admin approved):**  
    - Client clicks **Reject** on the order message → same rejection modal.  
    - Frontend calls `conversation_reply_update_mobile_api.php` with `order_status = 2`, `reject_reason`, `message_type = 'order'`.  
    - Backend updates **conversation_replies** (and may set `reject_reason` in the message JSON for `message_type = 'order'`).  
    - If `order_id` is present, frontend also calls `orders_status_api.php` with `status_id = 7` (مرفوض) and `reject_reason`; backend updates **orders** (`status_id`, `reject_reason`) and may send notifications.

### Fields/statuses updated

- **conversation_replies**  
  - `order_status`: `0` = pending, `1` = approved, `2` = rejected.  
  - `reject_reason`: set when rejection is submitted (and stored in message JSON for `message_type = 'order'` in one code path).  
  - For client_order approval: `message_type` → `'order'`, `message` → JSON now includes `order_id`, `serial`, `qr_token`, `qr_image`; `order_status` → `0` (pending client payment choice).

- **orders** (only after client_order is approved or when client rejects an already-created order)  
  - On **reject** from chat: `orders_status_api.php` sets `status_id = 7`, `reject_reason` on **orders**.

### What happens when a rejection reason is provided

1. **conversation_reply_update_mobile_api.php**  
   - If `order_status == 2` and `reject_reason` is non-empty:  
     - For `message_type === 'client_order'`: updates **conversation_replies** only: `order_status = 2`, `reject_reason = <value>`.  
     - For `message_type === 'order'`: updates **conversation_replies** (and may merge `reject_reason` into the message JSON).  
   - Sends mobile notifications (e.g. to client for client_order rejection, to admins/users for order rejection).

2. **orders_status_api.php** (when client rejects and `order_id` exists)  
   - Sets **orders** `status_id = 7`, `reject_reason = <value>`.  
   - Updates **conversation_replies** for the reply whose message contains this `order_id`: merges `reject_reason` into message JSON.  
   - May send notifications and handle points/cancellation logic for status 5/7.

3. **UI**  
   - Chat shows the rejection reason in the order card (red box) and removes Accept/Reject buttons.

---

## Section 3: Payment Method Selection

### How payment method is chosen

- Shown only for **client_order that has been approved** (i.e. reply is now `message_type = 'order'` with `order_id` in message and `order_status = 0`), and only for the **client** (not for manual orders from admin; manual orders show Accept/Reject only).
- Client clicks **Choose payment method** on that order message → Payment modal opens.
- Modal loads payment methods via **payment_method_api.php** and displays them (e.g. Cash, Visa, Apple Pay).
- Client selects one and clicks **Confirm**:
  - **Cash (id = 1):** Frontend calls `orders_status_api.php` with `order_id`, `status_id = 1`, `payment_method_id = 1`, then `conversation_reply_update_mobile_api.php` to set reply `order_status = 1` (and sync message/order_id/serial if needed).
  - **Visa (2) / Apple Pay (3):** Frontend may call `order_payment_visa_api.php` or `order_payment_applepay_api.php`; after payment success, order is updated (and conversation reply updated) via the same or similar status/payment APIs.

### API that handles payment selection and order state

- **orders_status_api.php**  
  - Accepts `order_id`, `status_id`, `payment_method_id`, optional `user_id`, optional `reject_reason`.  
  - Updates **orders**: `status_id`, and if `payment_method_id` is provided, `payment_method_id`.  
  - For status 1 (قيد العمل) with `payment_method_id`: may set serial, add points, deduct product quantities, and create a short confirmation message in **conversation_replies** (“شكرا لك تم استلام طلبك”).

- **conversation_reply_update_mobile_api.php**  
  - Used to keep the chat reply in sync: `order_status = 1`, and optionally update the reply `message` with `order_id`/serial after payment.

### How order state changes after payment selection

- **orders**: `status_id` → 1 (or 6 for Visa/Apple Pay until payment completes), `payment_method_id` set; serial may be assigned; points and inventory may be updated.
- **conversation_replies**: `order_status` → 1; message JSON may get `order_id`/serial.
- UI: Order card shows “Approved” and order number; action buttons are removed.

---

## Section 4: APIs Used

### 1. client_order_insert_api.php

- **Endpoint:** `backend/api/client_order_insert_api.php`  
- **Method:** POST  
- **Parameters (POST):**  
  - `client_id` (int, required)  
  - `category_id` (int, required)  
  - `phone` (string, required)  
  - `address` (string, required)  
  - `order_date` (string, required)  
  - `total` (float, required, > 0)  
  - `order_details` (JSON string, array of `{ product_id?, product_name_custom, price, note }`)  
  - `attachment[<index>][<fileIndex>]` or `attachment[<index>]` (files, optional)  
- **Response:**  
  - Success: `{ "status": "success", "conversation_id": <id>, "reply_id": <id> }`  
  - Error: `{ "status": "error", "message": "<text>" }`  
- **Related tables:** `users`, `conversations`, `conversation_replies`, `categories`; uploads in `../uploads/`.

---

### 2. client_order_approve_api.php

- **Endpoint:** `backend/api/client_order_approve_api.php`  
- **Method:** POST  
- **Parameters (POST):**  
  - `reply_id` (int, required)  
  - `user_id` (int, required; admin/employee performing approval)  
- **Response:**  
  - Success: `{ "status": "success", "order_id": <id>, "serial": <n>, "conversation_id": <id>, "reply_id": <id> }`  
  - Error: `{ "status": "error", "message": "<text>" }`  
- **Behavior:**  
  - Reads reply; ensures it is client_order (by `message_type` or JSON content: has products/total/order_date, no order_id).  
  - Creates row in **orders** (status_id = 6, serial, qr_token, qr_image).  
  - Inserts **order_details** (and **order_detail_attachments** if present).  
  - Updates **conversation_replies**: `message_type = 'order'`, `message` = JSON with `order_id`, `serial`, `qr_token`, `qr_image`, `order_status = 0`.  
  - Sends mobile notifications to client and optionally to conversation user.  
- **Related tables:** `conversation_replies`, `orders`, `order_details`, `order_detail_attachments`, `users`, `products`, `categories`.

---

### 3. conversation_reply_update_mobile_api.php

- **Endpoint:** `backend/api/conversation_reply_update_mobile_api.php`  
- **Method:** POST  
- **Parameters (POST):**  
  - `reply_id` (int, required)  
  - `client_id` (int, required)  
  - `order_status` (int: 0 pending, 1 approved, 2 rejected)  
  - `message_type` (string, e.g. `'order'`)  
  - `reject_reason` (string, optional)  
  - `order_id` (int, optional; used when approving to update message JSON)  
- **Response:**  
  - Success: `{ "status": "success", "conversation_id": <id>, "reply_id": <id>, "order_status": <n> }`  
  - Error: `{ "status": "error", "message": "<text>" }`  
- **Related tables:** `conversation_replies`, `conversations`, `users`, `categories`.

---

### 4. orders_status_api.php

- **Endpoint:** `backend/api/orders_status_api.php`  
- **Method:** POST  
- **Parameters (POST):**  
  - `order_id` (int, required)  
  - `status_id` (int, required; e.g. 1 = قيد العمل, 6 = معلق, 7 = مرفوض)  
  - `payment_method_id` (int, optional)  
  - `reject_reason` (string, optional)  
  - `user_id` (int, optional)  
- **Response:**  
  - Success: `{ "status": "success", "message": "...", "conversation_id": <id>, "user_id": <id> }`  
  - Error: `{ "status": "error", "message": "<text>" }`  
- **Related tables:** `orders`, `statuses`, `conversation_replies`, `conversations`, `order_details`, `products`, `categories`, `users` (points, notifications).

---

### 5. payment_method_api.php

- **Endpoint:** `backend/api/payment_method_api.php`  
- **Method:** POST (or GET; code uses GET in some flows)  
- **Parameters (POST):**  
  - `is_active` (int, optional; 1 to filter active only)  
- **Response:** JSON array of `{ id, name, name_en, is_active }`.  
- **Related tables:** `payment_methods`.

---

### 6. orders_fetch_api.php

- **Endpoint:** `backend/api/orders_fetch_api.php`  
- **Method:** POST  
- **Parameters (POST):**  
  - `order_id` (int)  
- **Response:**  
  - Success: `{ "status": "success", "data": [ { order fields including serial, qr_image, ... } ] }`  
- **Related tables:** `orders` (and related for full details).

---

### 7. conversation_fetch_list_client_api.php

- **Endpoint:** `backend/api/conversation_fetch_list_client_api.php`  
- **Method:** POST  
- **Parameters (POST):**  
  - `client_id` (int, required)  
  - `job_id` (optional, category filter)  
- **Response:** JSON array of conversations, each with `replies[]`; each reply includes `id`, `message`, `message_type`, `order_status`, `reject_reason`, `sender_id`, etc.  
- **Related tables:** `conversations`, `conversation_replies`, `users`, `categories`.

---

### 8. conversation_fetch_list_api_v2.php

- **Endpoint:** `backend/api/conversation_fetch_list_api_v2.php`  
- **Method:** POST  
- **Parameters (POST):**  
  - `user_id`, `user_type_id`, optional `job_id`  
- **Response:** `{ "conversations": [ ... ] }` with same reply shape (message_type, order_status, reject_reason). Used for admin/employee chat list.  
- **Related tables:** Same as above.

---

### 9. order_payment_applepay_api.php / order_payment_visa_api.php

- **Endpoints:** `backend/api/order_payment_applepay_api.php`, `backend/api/order_payment_visa_api.php`  
- **Method:** POST  
- **Role:** Process Visa/Apple Pay; after success, order and conversation reply are updated (e.g. via orders_status_api / conversation_reply_update_mobile_api or callback).  
- **Related tables:** `orders`, `conversation_replies`, payment gateway usage.

---

## Summary: client_order state flow

| Stage              | message_type   | order_status (reply) | orders row      | Client sees              | Admin/employee sees   |
|--------------------|----------------|----------------------|-----------------|--------------------------|------------------------|
| Created            | client_order   | 0                    | None            | “New Request” (pending)  | “New Request” + Approve/Reject |
| Admin rejected     | client_order   | 2                    | None            | “Rejected” + reason      | “Rejected” + reason    |
| Admin approved     | order          | 0                    | Yes (status 6)  | “Choose payment method”  | “Pending Approval”     |
| Client chose pay   | order          | 1                    | Yes (status 1) | “Approved” + order #     | “Approved” + order #   |
| Client rejected    | order          | 2                    | Yes (status 7) | “Rejected” + reason      | “Rejected” + reason     |

---

*Document generated from analysis of `chat.php` and backend APIs. No code was modified.*
