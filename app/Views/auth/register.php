<?= view('layouts/header') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Register</h2>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach(session()->getFlashdata('errors') as $err): ?>
                    <div><?= esc($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/register" class="card card-body">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mobile (optional)</label>
                <input type="text" name="mobile" class="form-control" placeholder="Mobile">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        <div class="mt-3">
            <a href="/login">Login</a>
            <a class="btn btn-outline-danger btn-sm ms-3" href="/google/login">Continue with Google</a>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>
