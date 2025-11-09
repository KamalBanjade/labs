<?php
include('../includes/connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .product-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .btn-sm {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SnapCart Admin</a>
            <span class="navbar-text">View Products</span>
        </div>
    </nav>

    <!-- Page Title -->
    <div class="bg-light py-3 mb-4 text-center">
        <h3>All Products</h3>
    </div>

    <!-- Products Table -->
    <div class="container-fluid px-4">
        <table class="table table-bordered table-hover align-middle">
            <thead class="text-center">
                <tr>
                    <th>#</th>
                    <th>Product Title</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $get_products = "SELECT p.product_id, p.product_title, p.product_image1, p.product_price, 
                                        c.category_title, b.brand_title 
                                 FROM `products` p
                                 JOIN `categories` c ON p.category_id = c.category_id
                                 JOIN `brands` b ON p.brand_id = b.brand_id
                                 ORDER BY p.product_id DESC";
                $result = mysqli_query($conn, $get_products);
                $num = 1;

                if (mysqli_num_rows($result) == 0) {
                    echo "<tr><td colspan='7' class='text-center text-muted'>No products found.</td></tr>";
                } else {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['product_id'];
                        $title = htmlspecialchars($row['product_title']);
                        $image = $row['product_image1'];
                        $price = number_format($row['product_price'], 2);
                        $category = $row['category_title'];
                        $brand = $row['brand_title'];

                        echo "
                        <tr class='text-center'>
                            <td>$num</td>
                            <td>$title</td>
                            <td>
                                <img src='product_images/$image' alt='$title' class='product-img'>
                            </td>
                            <td>₹$price</td>
                            <td>$category</td>
                            <td>$brand</td>
                            <td>
                                <div class='d-flex justify-content-center gap-2'>
                                    <a href='index.php?edit_product=$id' class='btn btn-sm btn-warning'>
                                        <i class='fas fa-edit'></i> Edit
                                    </a>
                                    <a href='index.php?delete_product=$id' class='btn btn-sm btn-danger'>
                                        <i class='fas fa-trash'></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>";
                        $num++;
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>