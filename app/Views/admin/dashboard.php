<?= view('layouts/admin_header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-shield-lock me-2"></i>Admin Dashboard</h2>
</div>

<!-- Action Buttons -->
<div class="row g-3 mb-5">
    <div class="col-md-3">
        <a href="/admin/products" class="btn btn-primary w-100 p-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-box-seam"></i> Manage Products
        </a>
    </div>
    <div class="col-md-3">
        <a href="/admin/categories" class="btn btn-success w-100 p-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-tags"></i> Manage Categories
        </a>
    </div>
    <div class="col-md-3">
        <a href="/admin/vendors" class="btn btn-info w-100 p-3 shadow-sm d-flex align-items-center justify-content-center gap-2 text-white">
            <i class="bi bi-people"></i> Manage Vendors
        </a>
    </div>
    <div class="col-md-3">
        <a href="/admin/customers" class="btn btn-dark w-100 p-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-people-fill"></i> Manage Customers
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card card-body text-center"><div>Total Orders</div><h3><?= esc((int)$totalOrders) ?></h3></div></div>
    <div class="col-md-2"><div class="card card-body text-center"><div>Total Revenue</div><h3>₹ <?= esc(number_format((float)$totalRevenue, 2)) ?></h3></div></div>
    <div class="col-md-2"><div class="card card-body text-center"><div>Total Commission</div><h3>₹ <?= esc(number_format((float)$totalCommission, 2)) ?></h3></div></div>
    <div class="col-md-2"><div class="card card-body text-center"><div>Vendors</div><h3><?= esc((int)$totalVendors) ?></h3></div></div>
    <div class="col-md-2"><div class="card card-body text-center"><div>Customers</div><h3><?= esc((int)$totalCustomers) ?></h3></div></div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-body">
            <h5 class="card-title">Orders Overview</h5>
            <div style="position: relative; height: 300px;">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-body">
            <h5 class="card-title">Revenue Overview</h5>
            <div style="position: relative; height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Real data from controller
const chartLabels = <?= $chartLabels ?>;
const ordersData = { 
    labels: chartLabels, 
    datasets: [{ 
        label: 'Orders', 
        data: <?= $chartOrders ?>, 
        borderColor: '#0d6efd', 
        backgroundColor: 'rgba(13,110,253,.2)',
        tension: 0.4,
        fill: true
    }] 
};
const revenueData = { 
    labels: chartLabels, 
    datasets: [{ 
        label: 'Revenue', 
        data: <?= $chartRevenue ?>, 
        borderColor: '#198754', 
        backgroundColor: 'rgba(25,135,84,.2)',
        tension: 0.4,
        fill: true
    }] 
};
new Chart(document.getElementById('ordersChart'), { type: 'line', data: ordersData, options: { maintainAspectRatio: false } });
new Chart(document.getElementById('revenueChart'), { type: 'line', data: revenueData, options: { maintainAspectRatio: false } });
</script>
<?= view('layouts/admin_footer') ?>
