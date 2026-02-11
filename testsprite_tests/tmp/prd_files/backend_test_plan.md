# Backend Test Plan

This document focuses on server-side logic, database integrity, API endpoints, and security controls.

## 1. Database & Schema

### 1.1. Data Integrity
*   **Users Table:**
    *   Verify passwords are hashed (Argon2/Bcrypt) in the database, NEVER plain text.
    *   Verify `email` field is Unique.
*   **Products Table:**
    *   Verify `vendor_id` correctly links to a valid User ID.
    *   Verify `price` and `stock` columns reject invalid types (e.g., negative numbers if constrained).
*   **Orders Table:**
    *   Verify `total_amount` matches the sum of `order_items`.

### 1.2. Migrations
*   **Run:** `php spark migrate`
*   **Check:** Verify all tables (`users`, `products`, `orders`, `order_items`, `categories`, `withdrawals`) are created with correct columns.

---

## 2. Authentication & Authorization (Logic)

### 2.1. Registration Logic (`Auth::registerPost`)
*   **Input:** Valid Email, Password, Confirm Password.
*   **Expected Behavior:** Create User record. Default role = User (3).
*   **Edge Case:** Register with existing email. Expect: Database error handled gracefully or Validation Error.

### 2.2. Login Logic (`Auth::loginPost`)
*   **Input:** Email + Correct Password.
*   **Expected Behavior:** Set Session (`isLoggedIn = true`, `user_id`, `role`).
*   **Security:** Verify Session Fixation protection (session ID should regenerate).

### 2.3. Middleware / Filters
*   **Role 1 (Admin):**
    *   Attempt accessing `/admin/dashboard` with Role 2 (Vendor) session.
    *   **Result:** HTTP 403 or Redirect to Login.
*   **Role 2 (Vendor):**
    *   Attempt accessing `/vendor/dashboard` with Role 3 (User) session.
    *   **Result:** HTTP 403 or Redirect.

---

## 3. Business Logic Controllers

### 3.1. Vendor Product Upload (`Vendor\Product::store`)
*   **Logic:**
    *   Check if `vendor_id` is automatically taken from Session (Security Check: User cannot inject another vendor's ID).
    *   Check `status` is forced to 'pending' by default.
*   **File Upload:**
    *   Upload non-image file (e.g., .exe, .php).
    *   **Result:** Validation should fail. File should NOT move to `/uploads`.

### 3.2. Order Processing (`Checkout::placeOrder`)
*   **Logic:**
    *   Calculate Total SERVER-SIDE based on Product IDs in Cart. (Security Check: Do not trust prices sent from Frontend).
    *   Deduct `stock` from `products` table upon successful order.
    *   Create `order` record.
    *   Create `order_items` records.
*   **Concurrency (Advanced):**
    *   Two users buy the last item simultaneously.
    *   **Result:** Only one order succeeds; second fails out-of-stock.

### 3.3. Admin Approvals (`Admin\Product::approve`)
*   **Logic:**
    *   Accepts Product ID.
    *   Updates `status` -> 'approved'.
    *   Verify invalid Product ID handles gracefully (404 Not Found).

---

## 4. API / Integration Testing

### 4.1. Razorpay Callback (`Checkout::verify`)
*   **Simulation:**
    *   Manually POST data to this endpoint acting as Razorpay.
    *   **Security:** Verify signature validation logic exists (if implemented). Without signature check, anyone can fake a payment.
*   **Outcome:** Order status updates to 'Paid'.

### 4.2. Routes
*   **Method Check:**
    *   Try GET request on POST-only routes (e.g., `/checkout/place`).
    *   **Result:** HTTP 405 Method Not Allowed / 404.

---

## 5. Security & Edge Cases
*   **SQL Injection:**
    *   Input `' OR 1=1 --` in Search bar.
    *   **Result:** Should treat as literal string (CodeIgniter Query Builder handles this).
*   **XSS (Cross-Site Scripting):**
    *   Input `<script>alert(1)</script>` as Product Name.
    *   **Result:** Output should be escaped on Home Page (`esc($name)`).
