<?= view('layouts/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-cart3 me-2"></i>Manage Orders</h2>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Order ID</th>
                        <th>User</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($orders)): ?>
                        <?php foreach($orders as $order): ?>
                            <tr>
                                <td class="ps-4 fw-bold">#<?= esc($order['id']) ?></td>
                                <td>
                                    <?php 
                                        // Fetch user name if not joined (simple fallback)
                                        $userModel = new \App\Models\UserModel();
                                        $user = $userModel->find($order['user_id']);
                                        echo esc($user['name'] ?? 'Guest');
                                    ?>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($order['created_at'])) ?><br>
                                    <small class="text-muted"><?= date('h:i A', strtotime($order['created_at'])) ?></small>
                                </td>
                                <td>
                                    <?php 
                                        $status = $order['status'];
                                        $badgeClass = match($status) {
                                            'paid', 'completed', 'delivered' => 'bg-success',
                                            'pending' => 'bg-warning text-dark',
                                            'cancelled' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                                </td>
                                <td class="fw-bold">₹<?= number_format($order['total_amount'], 2) ?></td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Update Status
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="/admin/orders/update/<?= $order['id'] ?>/paid">Mark Paid</a></li>
                                            <li><a class="dropdown-item" href="/admin/orders/update/<?= $order['id'] ?>/shipped">Mark Shipped</a></li>
                                            <li><a class="dropdown-item" href="/admin/orders/update/<?= $order['id'] ?>/delivered">Mark Delivered</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="/admin/orders/update/<?= $order['id'] ?>/cancelled">Cancel Order</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('layouts/admin_footer') ?>
