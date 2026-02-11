<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Marketplace | Premium Shopping</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Icons & Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  
  <style>
    :root {
        --primary-blue: #2563EB;
        --secondary-blue: #1D4ED8;
        --accent-amber: #F59E0B;
        --accent-amber-hover: #D97706;
        --text-dark: #1F2937;
        --text-gray: #6B7280;
        --bg-light: #F9FAFB;
    }
    body { 
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-light);
        color: var(--text-dark);
    }
    .navbar-custom {
        background-color: white;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    .navbar-brand {
        color: var(--primary-blue) !important;
        font-weight: 800;
        font-size: 1.5rem;
        letter-spacing: -0.025em;
    }
    .nav-link {
        color: var(--text-dark) !important;
        font-weight: 500;
        font-size: 0.95rem;
    }
    .nav-link:hover {
        color: var(--primary-blue) !important;
    }
    .btn-primary-custom {
        background-color: var(--primary-blue);
        border-color: var(--primary-blue);
        color: white;
    }
    .btn-primary-custom:hover {
        background-color: var(--secondary-blue);
        border-color: var(--secondary-blue);
    }
    .btn-accent {
        background-color: var(--accent-amber);
        border-color: var(--accent-amber);
        color: white;
        font-weight: 500;
    }
    .btn-accent:hover {
        background-color: var(--accent-amber-hover);
        border-color: var(--accent-amber-hover);
        color: white;
    }
    .dropdown-item:active {
        background-color: var(--primary-blue);
    }
    .sticky-top {
        z-index: 1020;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/"><i class="bi bi-bag-check-fill me-2"></i>Marketplace</a>
    
    <!-- Mobile Toggle -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Search Bar (Centered) -->

      <ul class="navbar-nav ms-auto align-items-center gap-3">
        
        <?php if(!session()->get('isLoggedIn')): ?>
           <li class="nav-item">
               <a href="/register" class="btn btn-outline-primary fw-semibold px-4 rounded-pill">Become a Vendor</a>
           </li>
           <li class="nav-item"><span class="text-secondary opacity-25">|</span></li>
           <li class="nav-item"><a class="nav-link" href="/login"><i class="bi bi-person me-1"></i> Login</a></li>
           <li class="nav-item"><a class="btn btn-primary-custom rounded-pill px-4" href="/register">Sign Up</a></li>
        <?php else: ?>
           
           <!-- Cart Icon -->
           <?php if(session()->get('role_id') == 3): ?>
                <?php 
                    $db = \Config\Database::connect();
                    $cartCount = $db->table('cart_items')->where('user_id', session()->get('user_id'))->countAllResults();
                ?>
                <li class="nav-item position-relative me-2">
                    <a class="nav-link fs-5" href="/cart">
                        <i class="bi bi-cart3"></i>
                        <?php if($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                <?= $cartCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
           <?php endif; ?>

           <!-- User Dropdown -->
           <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                  <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                      <i class="bi bi-person fw-bold text-primary"></i>
                  </div>
                  <span class="fw-medium"><?= esc(session()->get('name') ?? 'My Account') ?></span>
               </a>
               <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2 p-2">
                  <li><h6 class="dropdown-header text-uppercase small fw-bold tracking-wide">Account</h6></li>
                  
                  <?php if(session()->get('role_id') == 1): // Admin ?>
                        <li><a class="dropdown-item rounded-2" href="/admin/dashboard"><i class="bi bi-speedometer2 me-2"></i> Admin Panel</a></li>
                  <?php elseif(session()->get('role_id') == 2): // Vendor ?>
                        <li><a class="dropdown-item rounded-2" href="/vendor/dashboard"><i class="bi bi-grid me-2"></i> Dashboard</a></li>
                        <li><a class="dropdown-item rounded-2" href="/vendor/profile"><i class="bi bi-person-gear me-2"></i> Profile</a></li>
                  <?php else: // Customer ?>
                        <li><a class="dropdown-item rounded-2" href="/customer/profile"><i class="bi bi-person-circle me-2"></i> My Profile</a></li>
                        <li><a class="dropdown-item rounded-2" href="/orders"><i class="bi bi-box-seam me-2"></i> My Orders</a></li>
                  <?php endif; ?>
                  
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item rounded-2 text-danger" href="/logout"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
               </ul>
           </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4 flex-grow-1">
