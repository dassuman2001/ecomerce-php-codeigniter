<?= view('layouts/header') ?>

<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold"><i class="bi bi-bag-check me-2"></i>My Orders</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="/" class="btn btn-secondary">Continue Shopping</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Order ID</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($orders)): ?>
                        <?php foreach($orders as $row): ?>
                            <tr>
                                <td class="ps-4">
                                    <?= date('M d, Y', strtotime($row['created_at'])) ?><br>
                                    <small class="text-muted"><?= date('h:i A', strtotime($row['created_at'])) ?></small>
                                </td>
                                <td>#<?= esc($row['id']) ?></td>
                                <td class="fw-bold">₹<?= esc(number_format((float)$row['total_amount'], 2)) ?></td>
                                <td>
                                    <?php 
                                        $status = $row['status'];
                                        $badgeClass = match($status) {
                                            'paid', 'completed', 'delivered' => 'bg-success',
                                            'pending' => 'bg-warning text-dark',
                                            'cancelled' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="/orders/<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                                You haven't placed any orders yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
