# Comprehensive MVC Test Plan for E-Commerce Platform

This document serves as the **single source of truth** for testing the E-Commerce application. As an MVC (Monolithic) application built with CodeIgniter 4, the Frontend (Views) and Backend (Controllers/Models) are tightly integrated. This plan covers end-to-end testing, ensuring both the User Interface and Server-Side Logic function correctly together.

## 1. Project Overview & Test Environment

*   **Architecture:** MVC (Model-View-Controller)
*   **Framework:** CodeIgniter 4 (PHP 8.2+)
*   **Database:** MySQL
*   **Payment Gateway:** Razorpay
*   **Local Server Command:** `php spark serve` (Default: http://localhost:8080)

### 1.1. Prerequisite Checks
1.  **Database:** Ensure MySQL is running and configured in `.env`.
2.  **Migrations:** Run `php spark migrate` to ensure the latest schema is applied.
3.  **Server:** Ensure the app is accessible at `http://localhost:8080`.

---

## 2. Integrated Test Scenarios (Feature-by-Feature)

Each feature section below includes **Manual User Steps** (Frontend) and the corresponding **Backend Verification** (Database/Logic).

### 🐛 Feature Group A: Authentication

#### TC-MVC-001: User Registration
*   **Frontend Action:**
    1.  Navigate to `/register`.
    2.  Enter Name, Email (`test@example.com`), Password (`password123`), Confirm Password.
    3.  Click "Register".
*   **Backend Verification:**
    *   Check `users` table: New row exists.
    *   **Security:** Verify `password` column is a HASH (string starting with `$argon2id$`), NOT plain text.
    *   **Role:** Verify `role` column is set to `3` (Customer).

#### TC-MVC-002: User Login & Session
*   **Frontend Action:**
    1.  Navigate to `/login`.
    2.  Enter valid credentials. Click "Login".
    3.  Verify redirection to Home Page.
    4.  Verify "Login" link changes to "Logout" / "Logged in as...".
*   **Backend Verification:**
    *   Verify Session file created (in `writable/session/` or DB).
    *   **Security:** Verify attempting to access `/login` again redirects to Home.

---

### 📦 Feature Group B: Vendor Management

#### TC-MVC-003: Vendor Product Creation
*   **Pre-requisite:** Logged in as **Vendor** (Role 2).
*   **Frontend Action:**
    1.  Navigate to `/vendor/products/create`.
    2.  Fill form: Name="Test Widget", Price="100", Stock="50".
    3.  Upload Image: Select a valid `.jpg` or `.png`.
    4.  Click "Save".
*   **Backend Verification:**
    *   Check `products` table: New row exists.
    *   **Logic:** Verify `status` column is `'pending'` (Logic: Vendors cannot auto-publish).
    *   **File System:** Verify image file exists in `public/uploads/` (with randomized name).

#### TC-MVC-004: Vendor Dashboard Access Control
*   **Frontend Action:**
    1.  Log out. Log in as a **Customer** (Role 3).
    2.  Manually type URL `/vendor/dashboard`.
*   **Backend Verification:**
    *   **Security:** Application MUST deny access (Redirect to Login or show 403 Forbidden).

---

### 🛒 Feature Group C: Public Shopping & Checkout

#### TC-MVC-005: Product Search & Display
*   **Frontend Action:**
    1.  Go to Home Page `/`.
    2.  Enter "Widget" in Search Bar. Click Search.
*   **Backend Verification:**
    *   **Query Logic:** Verify `Home::index` controller executed `LIKE %Widget%` query.
    *   **Logic:** Only products with `status = 'approved'` should appear.

#### TC-MVC-006: Add to Cart (Session Persistence)
*   **Frontend Action:**
    1.  Click "Add to Cart" on a product.
    2.  Refresh the page.
    3.  Go to `/cart`.
*   **Backend Verification:**
    *   Verify Cart logic (Session-based) retains the item ID and Quantity `1`.

#### TC-MVC-007: Place Order (End-to-End)
*   **Frontend Action:**
    1.  Proceed to Checkout > Fill Address > "Place Order".
    2.  (Mock Payment) Complete Razorpay flow.
*   **Backend Verification:**
    *   Check `orders` table: New Order created with `status = 'paid'` (or 'pending' if payment failed).
    *   Check `order_items` table: Correct product links.
    *   **Inventory Logic:** Check `products` table: `stock` should decrease by 1.

---

### 🛡️ Feature Group D: Admin Administration

#### TC-MVC-008: Product Approval
*   **Pre-requisite:** Logged in as **Admin** (Role 1).
*   **Frontend Action:**
    1.  Go to `/admin/products`.
    2.  Find the "Test Widget" (Status: Pending).
    3.  Click "Approve".
*   **Backend Verification:**
    *   Check `products` table: `status` changed from `'pending'` -> `'approved'`.
    *   **Impact:** Verify product now appears on Public Home Page `/`.

---

## 3. Automated Test Integration (TestSprite)

This section maps the manual scenarios above to the **TestSprite Automation Plan** (`testsprite_backend_test_plan.json`). Use these IDs when running automated suites.

| ID | Test Scenario | Automated Coverage |
| :--- | :--- | :--- |
| **TC001** | User Registration | ✅ Covers unique email check & password hashing |
| **TC002** | User Login | ✅ Covers valid/invalid credentials |
| **TC004** | Vendor Product Creation | ✅ Covers image validation & pending status |
| **TC006** | Public Search | ✅ Covers XSS & SQL Injection protection |
| **TC008** | Order Placement | ✅ Covers server-side calculation & stock control |
| **TC010** | Admin Approvals | ✅ Covers valid approvals & error handling |

### 3.1. How to Run Automated Tests
(Assuming TestSprite or PHPUnit environment is active)

1.  **Unit Tests:** `php spark test` (Validates Model logic and Routes)
2.  **Feature Tests:** Run the custom generated test at `tests/feature/BackendTest.php`.

---

## 4. Known Gaps / Out of Scope (For Tester Awareness)

*   **No "Edit Product"**: Vendors cannot edit functionality yet.
*   **No "Forgot Password"**: Manual database reset required.
*   **No "Delete Account"**: GDPR compliance features missing.
