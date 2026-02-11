<?= view('layouts/header') ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Order #<?= esc($order['id']) ?></h2>
        <a href="/orders" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to Orders</a>
    </div>

    <div class="row">
        <!-- Order Info (Left) -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Items</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th class="text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($items as $item): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <?php if($item['image']): ?>
                                                    <img src="/uploads/products/<?= esc($item['image']) ?>" 
                                                         class="rounded me-3 border" style="width: 50px; height: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-light rounded me-3 border d-flex align-items-center justify-content-center text-muted" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="bi bi-image"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <span class="fw-medium"><?= esc($item['name']) ?></span>
                                            </div>
                                        </td>
                                        <td>₹<?= number_format($item['price'], 2) ?></td>
                                        <td>x<?= $item['quantity'] ?></td>
                                        <td class="text-end pe-4 fw-medium">
                                            ₹<?= number_format($item['price'] * $item['quantity'], 2) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary (Right) -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Order Date</span>
                        <span class="fw-medium"><?= date('M d, Y', strtotime($order['created_at'])) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Status</span>
                        <?php 
                            $status = $order['status'];
                            $badgeClass = match($status) {
                                'paid', 'completed', 'delivered' => 'text-success',
                                'pending' => 'text-warning',
                                'cancelled' => 'text-danger',
                                default => 'text-secondary'
                            };
                        ?>
                        <span class="fw-bold <?= $badgeClass ?> text-uppercase"><?= $status ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-medium">₹<?= number_format($order['total_amount'], 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-0">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success fw-medium">Free</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-primary">₹<?= number_format($order['total_amount'], 2) ?></span>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Shipping Details</h5>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold mb-1"><?= esc($order['shipping_name']) ?></h6>
                    <p class="mb-2 text-muted small"><?= esc($order['shipping_phone']) ?></p>
                    <p class="mb-0 text-muted">
                        <?= esc($order['shipping_address']) ?><br>
                        <?= esc($order['shipping_city']) ?>, <?= esc($order['shipping_state']) ?> - <?= esc($order['shipping_pincode']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
