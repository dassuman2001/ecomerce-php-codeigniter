<?= view('layouts/header') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Login</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <form method="post" action="/login" class="card card-body">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        <div class="mt-3 d-flex gap-3 align-items-center">
            <a href="/register">Register</a>
            <a class="btn btn-outline-danger btn-sm" href="/google/login">Continue with Google</a>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>
