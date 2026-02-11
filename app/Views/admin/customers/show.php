<?= view('layouts/admin_header') ?>

<div class="mb-4">
    <a href="/admin/customers" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to List</a>
</div>

<div class="row g-4">
    <!-- Customer Profile -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center p-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-person fs-1"></i>
                </div>
                <h4 class="fw-bold mb-1"><?= esc($customer['name']) ?></h4>
                <p class="text-muted mb-3">Customer ID: #<?= esc($customer['id']) ?></p>
                
                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="bi bi-envelope me-2"></i>Email</span>
                        <span><?= esc($customer['email']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="bi bi-phone me-2"></i>Mobile</span>
                        <span><?= esc($customer['mobile'] ?? 'N/A') ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="bi bi-calendar me-2"></i>Joined</span>
                        <span><?= date('M d, Y', strtotime($customer['created_at'])) ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Order History -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-bag-check me-2"></i>Order History</h5>
                <form method="get" action="" class="d-flex gap-2">
                    <input type="text" name="search_order" class="form-control form-control-sm" value="<?= esc($search_order ?? '') ?>" placeholder="Search Order ID or Product...">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Search</button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Order ID</th>
                                <th>Product Details</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($orders)): ?>
                                <?php foreach($orders as $row): ?>
                                    <tr>
                                        <td>
                                            <small><?= date('M d, Y', strtotime($row['created_at'])) ?></small><br>
                                            <small class="text-muted"><?= date('h:i A', strtotime($row['created_at'])) ?></small>
                                        </td>
                                        <td>#<?= esc($row['order_id'] ?? $row['id']) ?></td> <!-- Handle ambiguous ID -->
                                        <td>
                                            <div class="fw-bold"><?= esc($row['product_name']) ?></div>
                                            <small class="text-muted">Qty: <?= esc($row['quantity']) ?></small>
                                        </td>
                                        <td>₹<?= esc(number_format((float)($row['product_price'] * $row['quantity']), 2)) ?></td>
                                        <td>
                                            <?php 
                                                $status = $row['status']; 
                                                $badgeClass = match($status) {
                                                    'completed', 'paid', 'delivered' => 'bg-success',
                                                    'pending' => 'bg-warning text-dark',
                                                    'cancelled' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        No orders found for this customer.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/admin_footer') ?>
