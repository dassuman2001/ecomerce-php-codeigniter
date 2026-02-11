<?= view('layouts/header') ?>

<style>
    /* Premium Marketplace Styles */
    :root {
        --primary-blue: #2563EB;
        --secondary-blue: #1D4ED8;
        --accent-amber: #F59E0B;
        --accent-amber-hover: #D97706;
        --text-dark: #111827;
        --text-gray: #6B7280;
        --bg-light: #F3F4F6;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    body {
        background-color: var(--bg-light);
        font-family: 'Inter', sans-serif;
    }

    /* Hero Section */
    .hero-wrapper {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        padding: 4rem 0;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 3rem;
    }
    .hero-wrapper::before {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-content {
        position: relative;
        z-index: 10;
    }
    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        letter-spacing: -0.05rem;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }
    .hero-subtitle {
        font-size: 1.25rem;
        font-weight: 400;
        opacity: 0.9;
        margin-bottom: 2.5rem;
    }
    .btn-hero-primary {
        background-color: var(--accent-amber);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.2s;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    }
    .btn-hero-primary:hover {
        background-color: var(--accent-amber-hover);
        transform: translateY(-2px);
    }
    .btn-hero-secondary {
        background-color: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        color: white;
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.2s;
        margin-left: 1rem;
    }
    .btn-hero-secondary:hover {
        background-color: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
    }

    /* Section Headers */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }
    .section-link {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .section-link:hover {
        text-decoration: underline;
    }

    /* Categories */
    .category-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s;
        box-shadow: var(--card-shadow);
        border: 1px solid transparent;
        cursor: pointer;
        height: 100%;
    }
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-shadow-hover);
        border-color: var(--primary-blue);
    }
    .category-icon {
        font-size: 2rem;
        color: var(--primary-blue);
        margin-bottom: 1rem;
        background: #EFF6FF;
        width: 60px;
        height: 60px;
        line-height: 60px;
        border-radius: 50%;
        margin: 0 auto 1rem auto;
    }
    .category-name {
        font-weight: 600;
        color: var(--text-dark);
    }

    /* Product Cards */
    .product-card {
        background: white;
        border-radius: 12px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: all 0.2s;
        height: 100%;
        overflow: hidden;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--card-shadow-hover);
    }
    .card-img-wrapper {
        height: 200px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: white;
        position: relative;
    }
    .card-img-top {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: transform 0.3s;
    }
    .product-card:hover .card-img-top {
        transform: scale(1.05);
    }
    .wishlist-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        color: #9CA3AF;
        transition: all 0.2s;
        z-index: 2;
    }
    .wishlist-btn:hover {
        color: #EF4444;
        transform: scale(1.1);
    }
    .card-body {
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
    }
    .vendor-name {
        font-size: 0.75rem;
        color: var(--text-gray);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.25rem;
    }
    .product-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-decoration: none;
    }
    .product-title:hover {
        color: var(--primary-blue);
    }
    .rating-stars {
        color: #FBBF24;
        font-size: 0.8rem;
        margin-bottom: 0.75rem;
    }
    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
    }
    .product-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-dark);
    }
    .btn-add-cart {
        background-color: var(--accent-amber);
        color: white;
        border: none;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        transition: background-color 0.2s;
    }
    .btn-add-cart:hover {
        background-color: var(--accent-amber-hover);
    }

    /* Why Choose Us */
    .features-section {
        background: white;
        padding: 4rem 0;
        margin-top: 4rem;
    }
    .feature-box {
        text-align: center;
        padding: 1rem;
    }
    .feature-icon-wrapper {
        width: 64px;
        height: 64px;
        background: #EFF6FF;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem auto;
        color: var(--primary-blue);
        font-size: 1.75rem;
    }
    .feature-title {
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--text-dark);
    }
    .feature-text {
        color: var(--text-gray);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    /* Vendor CTA */
    .vendor-cta {
        background: linear-gradient(to right, #111827, #374151);
        color: white;
        padding: 4rem 0;
        text-align: center;
    }
</style>

<!-- Hero Section -->
<div class="hero-wrapper">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">Discover Products From Trusted Vendors</h1>
                <p class="hero-subtitle">Shop quality products from multiple sellers in one secure marketplace. Electronics, Fashion, Home & more.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#products-grid" class="btn btn-hero-primary">Shop Now</a>
                    <a href="/register" class="btn btn-hero-secondary">Become a Vendor</a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center position-relative">
                <!-- Using an illustration/icon representation -->
                <i class="bi bi-bag-heart-fill" style="font-size: 15rem; color: rgba(255,255,255,0.15);"></i>
                <div class="position-absolute top-50 start-50 translate-middle">
                     <i class="bi bi-cart4" style="font-size: 8rem; text-shadow: 0 10px 20px rgba(0,0,0,0.3);"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    
    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Featured Categories -->
    <div class="section-header">
        <h3 class="section-title">Featured Categories</h3>
        <a href="#" class="section-link">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row row-cols-2 row-cols-md-4 g-4 mb-5">
        <div class="col">
            <div class="category-card">
                <div class="category-icon"><i class="bi bi-phone"></i></div>
                <div class="category-name">Mobiles</div>
            </div>
        </div>
        <div class="col">
            <div class="category-card">
                <div class="category-icon"><i class="bi bi-laptop"></i></div>
                <div class="category-name">Laptops</div>
            </div>
        </div>
        <div class="col">
            <div class="category-card">
                <div class="category-icon"><i class="bi bi-watch"></i></div>
                <div class="category-name">Fashion</div>
            </div>
        </div>
        <div class="col">
            <div class="category-card">
                <div class="category-icon"><i class="bi bi-headphones"></i></div>
                <div class="category-name">Audio</div>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div id="products-grid" class="section-header">
        <h3 class="section-title">Latest Arrivals</h3>
        <form method="get" action="/" class="d-flex">
             <?php if(!empty($search)): ?>
                <a href="/" class="btn btn-sm btn-outline-secondary me-2">Clear Search</a>
             <?php endif; ?>
        </form>
    </div>

    <?php if(!empty($products)): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
            <?php foreach($products as $p): ?>
                <div class="col">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <button class="wishlist-btn" title="Add to Wishlist"><i class="bi bi-heart"></i></button>
                            <a href="/product/<?= $p['id'] ?>">
                                <?php if(!empty($p['image'])): ?>
                                    <img src="/uploads/<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>">
                                <?php else: ?>
                                    <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="vendor-name"><?= esc($p['vendor_name'] ?? 'Vendor') ?></div>
                            <a href="/product/<?= $p['id'] ?>" class="product-title" title="<?= esc($p['name']) ?>"><?= esc($p['name']) ?></a>
                            
                            <div class="rating-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span class="text-muted ms-1 small">(4.5)</span>
                            </div>

                            <div class="price-row">
                                <div class="product-price">₹<?= esc(number_format((float)$p['price'], 0)) ?></div>
                                <?php if($p['stock'] > 0): ?>
                                    <form action="/cart/add/<?= $p['id'] ?>" method="post">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn-add-cart" title="Add to Cart">
                                            <i class="bi bi-cart-plus-fill"></i> Add
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Sold Out</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            <?= $pager->links() ?>
        </div>

    <?php else: ?>
        <div class="text-center py-5 bg-white rounded-3 shadow-sm">
            <i class="bi bi-search display-1 text-muted mb-3 d-block"></i>
            <h4 class="text-muted fw-normal">No products found matching "<?= esc($search) ?>"</h4>
            <a href="/" class="btn btn-primary-custom mt-3">Clear Filters</a>
        </div>
    <?php endif; ?>

</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon-wrapper">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="feature-title">Secure Payments</h5>
                    <p class="feature-text">All transactions are secured with 256-bit encryption.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon-wrapper">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <h5 class="feature-title">Verified Vendors</h5>
                    <p class="feature-text">We verify every seller to ensure quality products.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon-wrapper">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h5 class="feature-title">Fast Delivery</h5>
                    <p class="feature-text">Get your products delivered within 3-5 business days.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon-wrapper">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </div>
                    <h5 class="feature-title">Easy Returns</h5>
                    <p class="feature-text">No questions asked return policy for 7 days.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Vendor CTA -->
<div class="vendor-cta">
    <div class="container">
        <h2 class="fw-bold mb-3">Want to sell your products here?</h2>
        <p class="lead mb-4 opacity-75">Join thousands of vendors and start selling to millions of customers today.</p>
        <a href="/register" class="btn btn-primary-custom btn-lg rounded-pill px-5">Start Selling</a>
    </div>
</div>

<?= view('layouts/footer') ?>
