<?= view('layouts/header') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Verify Mobile OTP</h2>

        <?php if (session()->getFlashdata('otp')): ?>
            <div class="alert alert-secondary">Development OTP: <strong><?= esc(session()->getFlashdata('otp')) ?></strong></strong></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form method="post" action="/verify-otp" class="card card-body">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Enter OTP</label>
                <input type="text" name="otp" class="form-control" placeholder="Enter OTP" required>
            </div>
            <button type="submit" class="btn btn-primary">Verify</button>
        </form>
    </div>
</div>
<?= view('layouts/footer') ?>
