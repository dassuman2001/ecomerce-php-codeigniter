<?= view('layouts/header') ?>
<div class="row justify-content-center">
	<div class="col-md-8">
		<h2>Vendor Registration</h2>

		<form method="post" action="/vendor/register" class="card card-body">
		<?= csrf_field() ?>

		<h4>Account Info</h4>
		<div class="mb-3">
			<label class="form-label">Full Name</label>
			<input type="text" name="name" class="form-control" placeholder="Full Name" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Login Email</label>
			<input type="email" name="email" class="form-control" placeholder="Login Email" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Password</label>
			<input type="password" name="password" class="form-control" placeholder="Password" required>
		</div>

		<h4>Business Info</h4>
		<div class="mb-3">
			<label class="form-label">Store Name</label>
			<input type="text" name="store_name" class="form-control" placeholder="Store Name" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Business Email</label>
			<input type="email" name="business_email" class="form-control" placeholder="Business Email" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Phone</label>
			<input type="text" name="phone" class="form-control" placeholder="Phone" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Business Address</label>
			<textarea name="address" class="form-control" placeholder="Business Address"></textarea>
		</div>

		<div class="d-flex justify-content-between align-items-center">
			<button type="submit" class="btn btn-primary">Register as Vendor</button>
			<a class="btn btn-outline-danger" href="/google/login">Continue with Google</a>
		</div>
		</form>
	</div>
</div>
<?= view('layouts/footer') ?>
