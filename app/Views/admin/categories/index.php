<?= view('layouts/admin_header') ?>

<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold"><i class="bi bi-tags me-2"></i>Categories</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="/admin/categories/create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Category</a>
        <a href="/admin/dashboard" class="btn btn-secondary ms-2">&larr; Back</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Category Name</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="ps-4">#<?= esc($cat['id']) ?></td>
                                <td class="fw-bold"><?= esc($cat['name']) ?></td>
                                <td class="text-end pe-4">
                                    <a href="/admin/categories/delete/<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center py-4 text-muted">No categories found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('layouts/admin_footer') ?>
