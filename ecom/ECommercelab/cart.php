<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include('./includes/connect.php');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    
    // Check if product already in cart
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        // Fetch product details
        $query = "SELECT * FROM products WHERE product_id = $product_id";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);
            $_SESSION['cart'][$product_id] = array(
                'product_id' => $product['product_id'],
                'product_title' => $product['product_title'],
                'product_price' => $product['product_price'],
                'product_image1' => $product['product_image1'],
                'quantity' => 1
            );
        }
    }
    header('Location: cart.php');
    exit;
}

// Handle Remove from Cart
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$product_id]);
    header('Location: cart.php');
    exit;
}

// Handle Update Quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
    }
    header('Location: cart.php');
    exit;
}

// Calculate totals
$subtotal = 0;
$total_items = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - SnapCart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .cart-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 15px;
        }
        .cart-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        .quantity-input {
            width: 70px;
            text-align: center;
        }
        .cart-summary {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
        }
        .empty-cart {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
        }
        .empty-cart i {
            font-size: 80px;
            color: #dee2e6;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="cart-container">
    <h1 class="mb-4"><i class="fas fa-shopping-cart"></i> Shopping Cart</h1>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted">Add some products to get started!</p>
            <a href="index.php" class="btn btn-primary mt-3">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <form method="post" action="cart.php">
                    <?php foreach ($_SESSION['cart'] as $product_id => $item): 
                        $item_total = $item['product_price'] * $item['quantity'];
                        $subtotal += $item_total;
                        $total_items += $item['quantity'];
                    ?>
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="./admin/product_images/<?php echo htmlspecialchars($item['product_image1']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['product_title']); ?>">
                            </div>
                            <div class="col-md-4">
                                <h5><?php echo htmlspecialchars($item['product_title']); ?></h5>
                                <p class="text-muted mb-0">$<?php echo number_format($item['product_price'], 2); ?> each</p>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Quantity</label>
                                <input type="number" 
                                       name="quantity[<?php echo $product_id; ?>]" 
                                       value="<?php echo $item['quantity']; ?>" 
                                       min="1" 
                                       class="form-control quantity-input">
                            </div>
                            <div class="col-md-2 text-end">
                                <h5 class="text-primary">$<?php echo number_format($item_total, 2); ?></h5>
                            </div>
                            <div class="col-md-1 text-end">
                                <a href="cart.php?remove=<?php echo $product_id; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Remove this item from cart?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div class="text-end mt-3">
                        <button type="submit" name="update_cart" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i> Update Cart
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="cart-summary">
                    <h4 class="mb-4">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Items (<?php echo $total_items; ?>):</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span class="text-success">FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <h5>Total:</h5>
                        <h5 class="text-primary">$<?php echo number_format($subtotal, 2); ?></h5>
                    </div>
                    <a href="checkout.php" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </a>
                    <a href="index.php" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>