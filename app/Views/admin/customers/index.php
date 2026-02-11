<?= view('layouts/admin_header') ?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold"><i class="bi bi-people me-2"></i>Manage Customers</h2>
    </div>
    <div class="col-md-6">
        <form method="get" action="/admin/customers" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Search by Name, Email, or Mobile...">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if (!empty($search)): ?>
                <a href="/admin/customers" class="btn btn-outline-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Registered On</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($customers)): ?>
                        <?php foreach($customers as $customer): ?>
                            <tr>
                                <td class="ps-4">#<?= esc($customer['id']) ?></td>
                                <td class="fw-bold"><?= esc($customer['name']) ?></td>
                                <td><a href="mailto:<?= esc($customer['email']) ?>" class="text-decoration-none"><?= esc($customer['email']) ?></a></td>
                                <td><?= esc($customer['mobile'] ?? 'N/A') ?></td>
                                <td><?= esc($customer['created_at']) ?></td>
                                <td class="text-end pe-4">
                                    <a href="/admin/customers/show/<?= (int)$customer['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View details
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                                No customers found matching your search.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    <?= $pager->links() ?>
</div>

<div class="mt-3">
    <a href="/admin/dashboard" class="btn btn-secondary">&larr; Back to Dashboard</a>
</div>

<?= view('layouts/admin_footer') ?>
