<?= view('layouts/header') ?>

<div class="container mt-5 text-center">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 500px;">
        <div class="card-body p-5">
            <div class="mb-4">
                <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-x-lg fs-1"></i>
                </div>
            </div>
            <h2 class="fw-bold text-danger mb-3">Payment Failed</h2>
            <p class="text-muted mb-4">The payment could not be processed or was cancelled. Please try again.</p>
            
            <a href="/checkout" class="btn btn-primary w-100 mb-2">Try Again</a>
            <a href="/cart" class="btn btn-outline-secondary w-100">Return to Cart</a>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
