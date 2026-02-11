<?= view('layouts/header') ?>

<div class="row pt-4">
    <div class="col-md-6 mb-4">
        <?php if(!empty($product['image'])): ?>
            <img src="/uploads/<?= esc($product['image']) ?>" class="img-fluid rounded shadow-sm w-100 border" alt="<?= esc($product['name']) ?>" style="max-height: 500px; object-fit: cover;">
        <?php else: ?>
            <div class="ratio ratio-1x1 bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center text-muted border rounded">
                <i class="bi bi-image fs-1"></i>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-md-6">
        <h1 class="fw-bold mb-2"><?= esc($product['name']) ?></h1>
        <div class="mb-3">
            <h3 class="text-primary fw-bold">₹<?= esc(number_format((float)$product['price'], 2)) ?></h3>
        </div>

        <div class="mb-4">
            <?php if((int)$product['stock'] > 0): ?>
                <span class="badge bg-success fs-6">In Stock</span>
            <?php else: ?>
                <span class="badge bg-danger fs-6">Out of Stock</span>
            <?php endif; ?>
        </div>

        <p class="lead text-muted mb-5"><?= esc($product['description'] ?? 'No description available for this product.') ?></p>

        <?php if((int)$product['stock'] > 0): ?>
            <form action="/cart/add/<?= $product['id'] ?>" method="post">
                <div class="d-flex align-items-center mb-4" style="max-width: 300px;">
                    <label class="me-3 fw-bold text-nowrap">Quantity:</label>
                    <div class="input-group">
                        <button class="btn btn-outline-secondary" type="button" id="btn-minus"><i class="bi bi-dash"></i></button>
                        <input type="number" name="quantity" id="quantity" class="form-control text-center bg-white" value="1" min="1" max="<?= $product['stock'] ?>" readonly>
                        <button class="btn btn-outline-secondary" type="button" id="btn-plus"><i class="bi bi-plus"></i></button>
                    </div>
                </div>

                <div class="d-grid gap-2 col-md-8">
                     <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-cart-plus me-2"></i> Add to Cart</button>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-danger">
                This item is currently out of stock.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const minus = document.getElementById('btn-minus');
        const plus = document.getElementById('btn-plus');
        const input = document.getElementById('quantity');
        const max = <?= (int)$product['stock'] ?>;

        if(minus && plus && input) {
            minus.addEventListener('click', () => {
                let val = parseInt(input.value);
                if(val > 1) input.value = val - 1;
            });

            plus.addEventListener('click', () => {
                let val = parseInt(input.value);
                if(val < max) input.value = val + 1;
            });
        }
    });
</script>

<?= view('layouts/footer') ?>
