<?php
session_start();
include('./includes/connect.php');
include('./functions/commonFunctions.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SnapCart - Your Comfortable Shoe Store</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        /* Custom Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
.navbar-brand img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 12px;
    border: 2px solid #ffffff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease;
}

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff !important;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #ffd700 !important;
        }

        /* Secondary Navbar */
        .navbar-secondary .navbar-text,
        .navbar-secondary .btn {
            font-size: 0.9rem;
        }

        /* Sidebar Styling */
        .sidebar {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .sidebar .nav-link {
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: #333 !important; /* Always visible */
            border-bottom: 1px solid #e9ecef;
        }

        .sidebar .nav-link:hover {
            background-color: #d0ebff;
            color: #0056b3 !important;
        }

        .sidebar .nav-item.bg-info .nav-link {
            background-color: #007bff;
            color: white !important;
            font-weight: 600;
        }

        /* Product Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .card-img-top {
            height: 180px;
            object-fit: cover;
            border-bottom: 1px solid #e9ecef;
        }

        .card-body {
            padding: 1.25rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-weight: 600;
            color: #0056b3;
            margin-bottom: 0.5rem;
        }

        .card-text {
            color: #555;
            flex-grow: 1;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .card-buttons {
            margin-top: auto;
            display: flex;
            gap: 10px; /* Space between buttons */
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
            flex: 1;
            text-align: center;
        }

        .btn-info {
            background-color: #007bff;
            border: none;
        }

        .btn-info:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        /* Footer */
        .footer {
            background-color: #007bff;
            color: white;
            padding: 1rem 0;
            font-size: 0.9rem;
            margin-top: 40px;
        }

        /* Search Form */
        .search-form {
            max-width: 300px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .logo {
                width: 40px;
                height: 40px;
            }
            .navbar-brand {
                font-size: 1.5rem;
            }
            .card-buttons {
                flex-direction: column;
            }
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<!-- Primary Navbar -->
<nav class="navbar navbar-expand-lg bg-info navbar-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
           <img src="admin/product_images/logo.jpg" alt="Logo">
            SnapCart
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Products</a>
                </li>
            </ul>
             <ul class="navbar-nav ms-auto pe-3">
    <li class="nav-item">
    <?php if (isset($_SESSION['user_id'])): ?>
        <!-- Logged in: Direct to cart.php -->
        <a class="nav-link btn btn-outline-primary position-relative" href="cart.php">
            <i class="fas fa-shopping-cart"></i>
            <?php 
            $cart_count = getCartItemCount();
            $cart_total = getCartTotal();
            ?>
            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                <?php echo $cart_count; ?>
            </span>
            <span class="ms-2">$<?php echo number_format($cart_total, 2); ?></span>
        </a>
    <?php else: ?>
        <!-- Guest: Link to login.php (or cart.php which redirects) -->
        <a class="nav-link btn btn-outline-primary position-relative" href="login.php" title="Login to view cart">
            <i class="fas fa-shopping-cart"></i>
            <?php 
            $cart_count = getCartItemCount();  // Still show guest session cart count
            $cart_total = getCartTotal();
            ?>
            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                <?php echo $cart_count; ?>
            </span>
            <span class="ms-2">$<?php echo number_format($cart_total, 2); ?></span>
        </a>
    <?php endif; ?>
</li>
</ul>
            <form class="d-flex search-form" role="search" method="GET" action="index.php">
    <input class="form-control me-2" type="search" name="search" placeholder="Search products..." 
           aria-label="Search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" required>
    <button class="btn btn-light btn-sm" type="submit">
        <i class="fas fa-search"></i>
    </button>
</form>
        </div>
    </div>
   
</nav>

<!-- Secondary Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-secondary py-2">
    <div class="container">
        <?php if (isset($_SESSION['user_name'])): ?>
            <span class="navbar-text">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        <?php else: ?>
            <span class="navbar-text">Welcome, Guest!</span>
            <div class="ms-auto">
                <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                <a href="register.php" class="btn btn-outline-light btn-sm ms-2">Register</a>
            </div>
        <?php endif; ?>
    </div>
</nav>

<!-- Main Content -->
<div class="container-fluid mt-4">
    <div class="row px-3">

        <!-- Sidebar -->
        <div class="col-md-2 mb-4">
            <div class="sidebar">
                <!-- Brands -->
                <ul class="navbar-nav">
                    <li class="nav-item bg-info">
                        <a class="nav-link" href="#"><h5 class="mb-0">Delivery Brands</h5></a>
                    </li>
                    <?php getBrands(); ?>
                </ul>

                <!-- Categories -->
                <ul class="navbar-nav mt-3">
                    <li class="nav-item bg-info">
                        <a class="nav-link" href="#"><h5 class="mb-0">Categories</h5></a>
                    </li>
                    <?php getCategories(); ?>
                </ul>
            </div>
        </div>

       <!-- Products Grid -->
<div class="col-md-10">
    <!-- Show clear search button if searching -->
    <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
    <div class="mb-3">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-times"></i> Clear Search
        </a>
    </div>
    <?php endif; ?>
    
    <div class="row g-4">
        <?php
        // Priority: Search > Brand > Category > Default
        if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
            searchProducts();
        } elseif (isset($_GET['brand'])) {
            getProductByBrand();
        } elseif (isset($_GET['category'])) {
            getProductByCategory();
        } else {
            getProducts();
        }
        ?>
    </div>
</div>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 SnapCart. All rights reserved. Comfort at your doorstep.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>