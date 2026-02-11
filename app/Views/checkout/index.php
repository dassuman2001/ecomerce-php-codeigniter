<?= view('layouts/header') ?>

<style>
    .checkout-container {
        background-color: #F3F4F6;
        padding: 3rem 0;
        min-height: 60vh;
    }
    .checkout-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 1.5rem;
    }
    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #E5E7EB;
    }
    .order-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #E5E7EB;
    }
    .order-item:last-child {
        border-bottom: none;
    }
    .item-image {
        width: 60px;
        height: 60px;
        object-fit: contain;
        border-radius: 8px;
        background: #F9FAFB;
        padding: 0.5rem;
        margin-right: 1rem;
    }
    .item-details {
        flex: 1;
    }
    .item-name {
        font-weight: 600;
        color: #111827;
        margin-bottom: 0.25rem;
    }
    .item-meta {
        font-size: 0.875rem;
        color: #6B7280;
    }
    .item-price {
        font-weight: 700;
        color: #111827;
        text-align: right;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        font-size: 1.125rem;
        font-weight: 700;
        color: #111827;
        border-top: 2px solid #E5E7EB;
        margin-top: 1rem;
    }
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    .form-control:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }
    .btn-proceed {
        background-color: #F59E0B;
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        transition: background-color 0.2s;
    }
    .btn-proceed:hover {
        background-color: #D97706;
    }
    .error-text {
        color: #DC2626;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
</style>

<div class="checkout-container">
    <div class="container">
        <h2 class="mb-4 fw-bold">Checkout</h2>

        <?php if (session()->get('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach (session()->get('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Order Summary -->
            <div class="col-lg-5 mb-4">
                <div class="checkout-card">
                    <h3 class="section-title">Order Summary</h3>
                    
                    <?php foreach($items as $item): ?>
                        <div class="order-item">
                            <?php if(!empty($item['image'])): ?>
                                <img src="/uploads/<?= esc($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="item-image">
                            <?php else: ?>
                                <div class="item-image d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="item-details">
                                <div class="item-name"><?= esc($item['name']) ?></div>
                                <div class="item-meta">Qty: <?= esc($item['quantity']) ?> × ₹<?= esc(number_format($item['price'], 2)) ?></div>
                            </div>
                            
                            <div class="item-price">
                                ₹<?= esc(number_format($item['total'], 2)) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="total-row">
                        <span>Grand Total:</span>
                        <span>₹<?= esc(number_format($grandTotal, 2)) ?></span>
                    </div>
                </div>
            </div>

            <!-- Shipping Address Form -->
            <div class="col-lg-7">
                <div class="checkout-card">
                    <h3 class="section-title">Shipping Address</h3>
                    
                    <form method="post" action="/checkout/place">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_name" class="form-control" 
                                       value="<?= old('shipping_name') ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="shipping_phone" class="form-control" 
                                       value="<?= old('shipping_phone') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" class="form-control" rows="3" 
                                      required><?= old('shipping_address') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_city" class="form-control" 
                                       value="<?= old('shipping_city') ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_state" class="form-control" 
                                       value="<?= old('shipping_state') ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pincode <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_pincode" class="form-control" 
                                       value="<?= old('shipping_pincode') ?>" maxlength="6" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-proceed">
                                <i class="bi bi-lock-fill me-2"></i>Proceed to Payment
                            </button>
                            <a href="/cart" class="btn btn-link d-block text-center mt-2">
                                <i class="bi bi-arrow-left me-1"></i>Back to Cart
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
