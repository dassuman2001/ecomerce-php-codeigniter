<?= view('layouts/admin_header') ?>

<div class="mb-4">
    <a href="/admin/vendors" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Vendors</a>
</div>

<div class="row g-4">
    <!-- Vendor Profile -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center p-4">
                <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-shop fs-1"></i>
                </div>
                <h4 class="fw-bold mb-1"><?= esc($vendor['store_name']) ?></h4>
                <div class="mb-3">
                    <?php if($vendor['status'] == 'approved'): ?>
                        <span class="badge bg-success">Approved</span>
                    <?php elseif($vendor['status'] == 'pending'): ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php else: ?>
                        <span class="badge bg-secondary"><?= esc($vendor['status']) ?></span>
                    <?php endif; ?>
                </div>
                
                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="bi bi-envelope me-2"></i>Email</span>
                        <span><?= esc($vendor['business_email']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="bi bi-phone me-2"></i>Phone</span>
                        <span><?= esc($vendor['phone']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="bi bi-geo-alt me-2"></i>Address</span>
                        <span class="text-end" style="max-width: 200px;"><?= esc($vendor['address']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="bi bi-calendar me-2"></i>Joined</span>
                        <span><?= date('M d, Y', strtotime($vendor['created_at'])) ?></span>
                    </li>
                </ul>

                <?php if($vendor['status'] == 'pending'): ?>
                    <div class="mt-4 d-grid">
                        <a href="/admin/vendors/approve/<?= $vendor['id'] ?>" class="btn btn-success">Approve Vendor</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Data Tabs -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#products" role="tab">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#orders" role="tab">Orders</a>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0">
                <div class="tab-content">
                    <!-- Products Tab -->
                    <div class="tab-pane fade show active" id="products" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($products)): ?>
                                        <?php foreach($products as $p): ?>
                                            <tr>
                                                <td class="fw-bold"><?= esc($p['name']) ?></td>
                                                <td>₹<?= esc(number_format((float)$p['price'], 2)) ?></td>
                                                <td><?= esc((int)$p['stock']) ?></td>
                                                <td>
                                                    <?php if($p['status'] == 'approved'): ?>
                                                        <span class="badge bg-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                     <?php if($p['status'] == 'pending'): ?>
                                                        <a href="/admin/products/approve/<?= $p['id'] ?>" class="btn btn-sm btn-outline-success">Approve</a>
                                                     <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center py-4 text-muted">No products listed.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="orders" role="tabpanel">
                        <div class="table-responsive">
                             <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Order ID</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($orders)): ?>
                                        <?php foreach($orders as $o): ?>
                                            <tr>
                                                <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                                                <td>#<?= esc($o['order_id']) ?></td>
                                                <td><?= esc($o['product_name']) ?></td>
                                                <td><?= esc($o['quantity']) ?></td>
                                                <td>₹<?= esc(number_format((float)$o['price'] * $o['quantity'], 2)) ?></td>
                                                <td>
                                                     <span class="badge bg-secondary"><?= esc($o['order_status']) ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">No orders found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/admin_footer') ?>
