<?= view('layouts/header') ?>
<h2>Your Cart</h2>

<a class="btn btn-link" href="/">Continue Shopping</a>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger" style="color:#a94442; background:#f2dede; padding:10px; border:1px solid #ebccd1; margin:10px 0;">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success" style="color:#3c763d; background:#dff0d8; padding:10px; border:1px solid #d6e9c6; margin:10px 0;">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if(!empty($items)): ?>

<table class="table table-striped">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php 
$grandTotal = 0;
foreach($items as $item): 
$grandTotal += $item['total'];
?>
<tr>
    <td><?= esc($item['name']) ?></td>
    <td><?= esc(number_format((float)$item['price'], 2)) ?></td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <form method="post" action="/cart/update/<?= $item['id'] ?>" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="decrease">
                <button type="submit" class="btn btn-sm btn-outline-secondary" style="width: 30px; height: 30px; padding: 0;">
                    <i class="bi bi-dash"></i>
                </button>
            </form>
            <span class="fw-bold" style="min-width: 30px; text-align: center;"><?= esc((int)$item['quantity']) ?></span>
            <form method="post" action="/cart/update/<?= $item['id'] ?>" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="increase">
                <button type="submit" class="btn btn-sm btn-outline-secondary" style="width: 30px; height: 30px; padding: 0;">
                    <i class="bi bi-plus"></i>
                </button>
            </form>
        </div>
    </td>
    <td><?= esc(number_format((float)$item['total'], 2)) ?></td>
    <td>
        <a class="btn btn-sm btn-outline-danger" href="/cart/remove/<?= $item['id'] ?>">Remove</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<h3>Grand Total: <?= esc(number_format((float)$grandTotal, 2)) ?></h3>
<a href="/checkout" class="btn btn-primary mt-3">
    <i class="bi bi-lock-fill me-2"></i>Proceed to Checkout
</a>


<?php else: ?>
<div class="alert alert-warning">Your cart is empty.</div>
<?php endif; ?>
<?= view('layouts/footer') ?>
