<?= view('layouts/admin_header') ?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold"><i class="bi bi-people me-2"></i>Vendor Applications</h2>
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
                        <th class="ps-4">ID</th>
                        <th>Store Info</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($vendors)): ?>
                        <?php foreach ($vendors as $vendor): ?>
                            <tr>
                                <td class="ps-4">#<?= esc($vendor['id']) ?></td>
                                <td>
                                    <div class="fw-bold"><?= esc($vendor['store_name']) ?></div>
                                    <small class="text-muted">Since <?= date('M Y', strtotime($vendor['created_at'] ?? 'now')) ?></small>
                                </td>
                                <td>
                                    <div><i class="bi bi-envelope me-1"></i> <a href="mailto:<?= esc($vendor['business_email']) ?>" class="text-decoration-none"><?= esc($vendor['business_email']) ?></a></div>
                                    <div><i class="bi bi-phone me-1"></i> <?= esc($vendor['phone']) ?></div>
                                </td>
                                <td>
                                    <?php if($vendor['status'] == 'approved'): ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php elseif($vendor['status'] == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= esc($vendor['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="/admin/vendors/show/<?= $vendor['id'] ?>" class="btn btn-sm btn-primary me-1">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <?php if ($vendor['status'] == 'pending'): ?>
                                        <a href="/admin/vendors/approve/<?= $vendor['id'] ?>" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-lg"></i> Approve
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-secondary" disabled>Approved</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No vendor applications found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('layouts/admin_footer') ?>
