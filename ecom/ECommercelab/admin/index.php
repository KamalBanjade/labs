
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VegMart</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css">

    <style>
        /* Custom Admin Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

     .navbar-brand img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease;
}

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0056b3 !important;
        }

        /* Admin Image */
        .admin_image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid #007bff;
            object-fit: cover;
            margin: 0 auto 10px auto;
            display: block;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Sidebar Styling */
        .sidebar {
            border-right: 1px solid #dee2e6;
            min-height: calc(100vh - 70px);
            padding-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .sidebar h5 {
            color: #007bff;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
        }

        .nav-pills .nav-link {
            color: #495057;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-pills .nav-link:hover {
            background-color: #d0ebff;
            color: #0056b3;
        }

        .nav-pills .nav-link.active {
            background-color: #007bff;
            color: white;
            font-weight: 600;
        }

        .nav-pills .nav-link i {
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-title {
            font-weight: 600;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        /* Footer */
        footer.footer {
            background-color: #007bff;
            color: white;
            padding: 1rem 0;
            font-size: 0.9rem;
            margin-top: 40px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
                padding-bottom: 10px;
            }
            .row > [class*="col-"] {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-info">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="product_images/logo.jpg" alt="Logo">
                    <span>SnapCart Admin</span>
                </a>
                <span class="navbar-text text-dark fw-bold">
                    Welcome, Admin
                </span>
            </div>
        </nav>

        <!-- Page Title -->
        <div class="bg-light py-3">
            <h3 class="text-center mb-0 main-title">Admin Control Panel</h3>
        </div>

        <!-- Main Content Row -->
        <div class="row g-3">
            <!-- Sidebar -->
            <div class="col-md-2">
                <div class="sidebar px-2">
                    <!-- Admin Profile -->
                    <div class="text-center mb-4">
                        <img src="product_images/admin.png" alt="Admin Image" class="admin_image">
                        <p class="mb-0 fw-bold">Kamal Banjade</p>
                        <small class="text-muted">Administrator</small>
                    </div>

                    <!-- Navigation -->
                    <ul class="nav flex-column nav-pills">
                        <li>
                            <a href="insert_products.php" class="nav-link">
                                <i class="fas fa-plus-circle"></i> Insert Products
                            </a>
                        </li>
                       <li>
    <a href="index.php?view_products" class="nav-link"><i class="fas fa-box-open"></i> View Products</a>
</li>
                        <li>
                            <a href="?insert_categories" class="nav-link">
                                <i class="fas fa-tags"></i> Insert Categories
                            </a>
                        </li>
                        <li>
                            <a href="view_categories.php" class="nav-link"><i class="fas fa-list"></i> View Categories</a>
                        </li>
                        <li>
                            <a href="?insert_brands" class="nav-link">
                                <i class="fas fa-copyright"></i> Insert Brands
                            </a>
                        </li>
                        <li>
                            <a href="view_brands.php" class="nav-link"><i class="fas fa-building"></i> View Brands</a>
                        </li>
                        <li>
                            <a href="#" class="nav-link">
                                <i class="fas fa-shopping-cart"></i> All Orders
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-link">
                                <i class="fas fa-money-bill-wave"></i> All Payments
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-link">
                                <i class="fas fa-users"></i> List Users
                            </a>
                        </li>
                        <li>
                            <a href="logout.php" class="nav-link text-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-md-10">
                <div class="container my-4">
                   <?php
if (isset($_GET['insert_categories'])) {
    include('insert_categories.php');
} elseif (isset($_GET['insert_brands'])) {
    include('insert_brands.php');
} elseif (isset($_GET['edit_product'])) {
    include('edit_product.php');
} elseif (isset($_GET['view_products'])) {
    include('view_products.php');
} else {
    echo '
    <div class="text-center py-5">
        <h4 class="text-muted">Select an action from the sidebar to get started</h4>
        <i class="fas fa-cog fa-3x text-secondary mt-3"></i>
    </div>';
}
?>      
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer text-center">
            <p class="mb-0">&copy; 2025 VegMart. All rights reserved.</p>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>