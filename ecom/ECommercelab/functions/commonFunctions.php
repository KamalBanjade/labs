<?php
// Including connect file
include('./includes/connect.php');

// Function to get all products (randomized, limited to 9)
function getProducts() {
    global $conn;
    // Only show if neither brand nor category is selected
    if (!isset($_GET['brand']) && !isset($_GET['category'])) {
        $select_query = "SELECT * FROM `products` ORDER BY RAND() LIMIT 0,9";
        $result_query = mysqli_query($conn, $select_query);

        if (!$result_query) {
            echo "<div class='alert alert-danger'>Database query failed.</div>";
            return;
        }

        if (mysqli_num_rows($result_query) == 0) {
            echo "<h2 class='text-center text-danger'>No products found.</h2>";
            return;
        }

        while ($row = mysqli_fetch_assoc($result_query)) {
            $prod_id = $row['product_id'];
            $prod_title = htmlspecialchars($row['product_title']);
            $prod_desc = htmlspecialchars($row['product_description']);
            $prod_img1 = $row['product_image1'];
            $prod_price = number_format($row['product_price'], 2);
            $brand_id = $row['brand_id'];
            $cat_id = $row['category_id'];

            echo "
            <div class='col-md-4 mb-4'>
                <div class='card h-100 shadow-sm'>
                    <img src='./admin/product_images/$prod_img1' class='card-img-top' alt='$prod_title' style='height: 200px; object-fit: cover;'>
                    <div class='card-body d-flex flex-column'>
                        <h5 class='card-title'>$prod_title</h5>
                        <p class='card-text text-muted flex-grow-1'>$prod_desc</p>
                        <p class='fw-bold text-primary'>\$ $prod_price</p>
                        <div class='mt-auto'>
                            <form method='post' action='cart.php' style='margin-bottom: 0.5rem;'>
    <input type='hidden' name='product_id' value='$prod_id'>
    <button type='submit' name='add_to_cart' class='btn btn-info btn-sm w-100'>Add To Cart</button>
</form>
                            <a href='product_details.php?product_id=$prod_id' class='btn btn-secondary btn-sm w-100'>View More</a>
                        </div>
                    </div>
                </div>
            </div>";
        }
    }
}

function getCartItemCount() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

// Function to get cart total price
function getCartTotal() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['product_price'] * $item['quantity'];
    }
    return $total;
}

function searchProducts() {
    global $conn;
    if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
        $search_term = mysqli_real_escape_string($conn, trim($_GET['search']));
        
        // Search in product title, description, and keywords
        $select_query = "SELECT * FROM `products` 
                        WHERE `product_title` LIKE '%$search_term%' 
                        OR `product_description` LIKE '%$search_term%' 
                        OR `product_keywords` LIKE '%$search_term%'";
        
        $result_query = mysqli_query($conn, $select_query);

        if (!$result_query) {
            echo "<div class='alert alert-danger'>Database error.</div>";
            return;
        }

        $num_rows = mysqli_num_rows($result_query);
        
        if ($num_rows == 0) {
            echo "
            <div class='col-12'>
                <div class='alert alert-warning text-center'>
                    <h4><i class='fas fa-search'></i> No products found for '$search_term'</h4>
                    <p>Try different keywords or <a href='index.php' class='alert-link'>browse all products</a></p>
                </div>
            </div>";
            return;
        }

        // Display search results count
        echo "<div class='col-12 mb-3'>
                <div class='alert alert-info'>
                    <i class='fas fa-check-circle'></i> Found <strong>$num_rows</strong> product(s) for '<strong>" . htmlspecialchars($search_term) . "</strong>'
                </div>
              </div>";

        while ($row = mysqli_fetch_assoc($result_query)) {
            $prod_id = $row['product_id'];
            $prod_title = htmlspecialchars($row['product_title']);
            $prod_desc = htmlspecialchars($row['product_description']);
            $prod_img1 = $row['product_image1'];
            $prod_price = number_format($row['product_price'], 2);

            echo "
            <div class='col-md-4 mb-4'>
                <div class='card h-100 shadow-sm'>
                    <img src='./admin/product_images/$prod_img1' class='card-img-top' alt='$prod_title' style='height: 200px; object-fit: cover;'>
                    <div class='card-body d-flex flex-column'>
                        <h5 class='card-title'>$prod_title</h5>
                        <p class='card-text text-muted flex-grow-1'>$prod_desc</p>
                        <p class='fw-bold text-primary'>\$ $prod_price</p>
                        <div class='mt-auto'>
                            <form method='post' action='cart.php' style='margin-bottom: 0.5rem;'>
                                <input type='hidden' name='product_id' value='$prod_id'>
                                <button type='submit' name='add_to_cart' class='btn btn-info btn-sm w-100'>Add To Cart</button>
                            </form>
                            <a href='product_details.php?product_id=$prod_id' class='btn btn-secondary btn-sm w-100'>View More</a>
                        </div>
                    </div>
                </div>
            </div>";
        }
    }
}

// Function to get all categories in sidebar
function getCategories() {
    global $conn;
    $select_query = "SELECT * FROM `categories`";
    $result = mysqli_query($conn, $select_query);

    if (!$result) {
        echo "<li class='nav-item'><a class='nav-link text-light'>Error loading categories</a></li>";
        return;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $category_title = htmlspecialchars($row['category_title']);
        $category_id = $row['category_id'];
        echo "
        <li class='nav-item'>
            <a class='nav-link text-light' href='index.php?category=$category_id'>
                <h5>$category_title</h5>
            </a>
        </li>";
    }
}

// Function to get all brands in sidebar
function getBrands() {
    global $conn;
    $select_query = "SELECT * FROM `brands`";
    $result = mysqli_query($conn, $select_query);

    if (!$result) {
        echo "<li class='nav-item'><a class='nav-link text-light'>Error loading brands</a></li>";
        return;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $brand_title = htmlspecialchars($row['brand_title']);
        $brand_id = $row['brand_id'];
        echo "
        <li class='nav-item'>
            <a class='nav-link text-light' href='index.php?brand=$brand_id'>
                <h5>$brand_title</h5>
            </a>
        </li>";
    }
}

// Function to get products by brand
function getProductByBrand() {
    global $conn;
    if (isset($_GET['brand'])) {
        // Sanitize input
        $brand_id = intval($_GET['brand']);
        $select_query = "SELECT * FROM `products` WHERE brand_id = $brand_id";
        $result_query = mysqli_query($conn, $select_query);

        if (!$result_query) {
            echo "<div class='alert alert-danger'>Database error.</div>";
            return;
        }

        $num_rows = mysqli_num_rows($result_query);
        if ($num_rows == 0) {
            echo "<h2 class='text-center text-danger'>No products found for this brand.</h2>";
            return;
        }

        while ($row = mysqli_fetch_assoc($result_query)) {
            $prod_id = $row['product_id'];
            $prod_title = htmlspecialchars($row['product_title']);
            $prod_desc = htmlspecialchars($row['product_description']);
            $prod_img1 = $row['product_image1'];
            $prod_price = number_format($row['product_price'], 2);

            echo "
            <div class='col-md-4 mb-4'>
                <div class='card h-100 shadow-sm'>
                    <img src='./admin/product_images/$prod_img1' class='card-img-top' alt='$prod_title' style='height: 200px; object-fit: cover;'>
                    <div class='card-body d-flex flex-column'>
                        <h5 class='card-title'>$prod_title</h5>
                        <p class='card-text text-muted flex-grow-1'>$prod_desc</p>
                        <p class='fw-bold text-primary'>\$ $prod_price</p>
                        <div class='mt-auto'>
                            <form method='post' action='cart.php' style='margin-bottom: 0.5rem;'>
    <input type='hidden' name='product_id' value='$prod_id'>
    <button type='submit' name='add_to_cart' class='btn btn-info btn-sm w-100'>Add To Cart</button>
</form>
                            <a href='product_details.php?product_id=$prod_id' class='btn btn-secondary btn-sm w-100'>View More</a>
                        </div>
                    </div>
                </div>
            </div>";
        }
    }
}

// Function to get products by category
function getProductByCategory() {
    global $conn;
    if (isset($_GET['category'])) {
        // Sanitize input
        $category_id = intval($_GET['category']);
        $select_query = "SELECT * FROM `products` WHERE category_id = $category_id";
        $result_query = mysqli_query($conn, $select_query);

        if (!$result_query) {
            echo "<div class='alert alert-danger'>Database error.</div>";
            return;
        }

        $num_rows = mysqli_num_rows($result_query);
        if ($num_rows == 0) {
            echo "<h2 class='text-center text-danger'>No products found for this category.</h2>";
            return;
        }

        while ($row = mysqli_fetch_assoc($result_query)) {
            $prod_id = $row['product_id'];
            $prod_title = htmlspecialchars($row['product_title']);
            $prod_desc = htmlspecialchars($row['product_description']);
            $prod_img1 = $row['product_image1'];
            $prod_price = number_format($row['product_price'], 2);

            echo "
            <div class='col-md-4 mb-4'>
                <div class='card h-100 shadow-sm'>
                    <img src='./admin/product_images/$prod_img1' class='card-img-top' alt='$prod_title' style='height: 200px; object-fit: cover;'>
                    <div class='card-body d-flex flex-column'>
                        <h5 class='card-title'>$prod_title</h5>
                        <p class='card-text text-muted flex-grow-1'>$prod_desc</p>
                        <p class='fw-bold text-primary'>\$ $prod_price</p>
                        <div class='mt-auto'>
                            <form method='post' action='cart.php' style='margin-bottom: 0.5rem;'>
    <input type='hidden' name='product_id' value='$prod_id'>
    <button type='submit' name='add_to_cart' class='btn btn-info btn-sm w-100'>Add To Cart</button>
</form>
                          <a href='product_details.php?product_id=$prod_id' class='btn btn-secondary btn-sm w-100'>View More</a>

                        </div>
                    </div>
                </div>
            </div>";
        }
    }
}
?>