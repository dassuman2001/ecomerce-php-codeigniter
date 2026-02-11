<?= view('layouts/admin_header') ?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold"><i class="bi bi-box-seam me-2"></i>Product Mgmt</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="/admin/dashboard" class="btn btn-secondary">&larr; Back</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td class="ps-4">
                            <?php if(!empty($p['image'])): ?>
                                <img src="/uploads/<?= esc($p['image']) ?>" alt="Img" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                <span class="badge bg-light text-dark border">No Img</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold"><?= esc($p['name']) ?></td>
                        <td>₹<?= esc(number_format((float)$p['price'], 2)) ?></td>
                        <td><?= esc($p['stock']) ?></td>
                        <td>
                            <?php if($p['status'] == 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php elseif($p['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= esc($p['status']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <?php if ($p['status'] == 'pending'): ?>
                                <a href="/admin/products/approve/<?= $p['id'] ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-lg"></i> Approve
                                </a>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary" disabled>Approved</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="text-center py-4 text-muted">No products found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('layouts/admin_footer') ?>
