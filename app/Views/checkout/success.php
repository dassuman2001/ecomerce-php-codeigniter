<?= view('layouts/header') ?>

<div class="container mt-5 text-center">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 500px;">
        <div class="card-body p-5">
            <div class="mb-4">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-check-lg fs-1"></i>
                </div>
            </div>
            <h2 class="fw-bold text-success mb-3">Payment Successful!</h2>
            <p class="text-muted mb-4">Thank you for your purchase. Your order has been placed successfully.</p>
            
            <a href="/orders" class="btn btn-primary w-100 mb-2">View Your Orders</a>
            <a href="/" class="btn btn-outline-secondary w-100">Continue Shopping</a>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
