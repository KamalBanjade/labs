<?php
include('./includes/connect.php');

// Check if product_id is passed
if (isset($_GET['product_id'])) {  // ✅ Check for 'product_id'
    $product_id = intval($_GET['product_id']); // ✅ Get 'product_id'
    $query = "SELECT * FROM products WHERE product_id = $product_id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else {
        echo "<h3>Product not found!</h3>";
        exit;
    }
} else {
    echo "<h3>No product selected!</h3>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['product_title']; ?> - SnapCart</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            color: #333;
        }
        .product-details-container {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 20px 40px;
        }
        .product-details-container img {
            width: 300px;
            border-radius: 12px;
        }
        .product-info {
            margin-left: 40px;
        }
        .product-content {
            display: flex;
            align-items: flex-start;
            gap: 40px;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #007bff;
            color: #fff;
        }
        .btn-secondary {
            background: #6c757d;
            color: #fff;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        .price {
            font-size: 1.3rem;
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="product-details-container">
    <div class="product-content">
        <img src="./admin/product_images/<?php echo $product['product_image1']; ?>" alt="<?php echo $product['product_title']; ?>">
        <div class="product-info">
            <h2><?php echo $product['product_title']; ?></h2>
            <p class="price">$<?php echo $product['product_price']; ?></p>
            <p><strong>Description:</strong><br><?php echo $product['product_description']; ?></p>
            <p><strong>Keywords:</strong> <?php echo $product['product_keywords']; ?></p>

            <form method="post" action="cart.php">
    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
    <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
</form>

            <a href="index.php" class="btn-secondary">← Back to Products</a>
        </div>
    </div>
</div>

</body>
</html>
