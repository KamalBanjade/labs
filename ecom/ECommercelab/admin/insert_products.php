<?php
include('../includes/connect.php');

if (isset($_POST['insert_product'])) {
    $product_Title   = trim($_POST['product_title']);
    $product_Desc    = trim($_POST['description']);
    $product_Key     = trim($_POST['product_keywords']);
    $product_Cat     = $_POST['product_category'];
    $product_Brand   = $_POST['product_brand'];
    $product_Price   = $_POST['product_price'];
    $product_Status  = 'true';

    $product_Image1 = $_FILES['product_image1']['name'];
    $temp_Image1 = $_FILES['product_image1']['tmp_name'];

    if (
        empty($product_Title) || empty($product_Desc) || empty($product_Key) ||
        empty($product_Cat) || empty($product_Brand) || empty($product_Price) ||
        empty($product_Image1)
    ) {
        echo "<script>alert('Please fill all the fields');</script>";
        exit();
    }

    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['product_image1']['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        echo "<script>alert('Invalid image format. Only JPEG, PNG, GIF, or WEBP allowed.');</script>";
        exit();
    }

    // Generate unique filename with .jpg extension
    $file_extension = pathinfo($product_Image1, PATHINFO_EXTENSION);
    $base_name = pathinfo($product_Image1, PATHINFO_FILENAME);
    $new_filename = $base_name . '_' . time() . '.jpg';
    
    $uploadDir = "./product_images/";
    $destination = $uploadDir . $new_filename;

    // Convert image to JPG
    $image = null;
    
    switch ($file_type) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($temp_Image1);
            break;
        case 'image/png':
            $image = imagecreatefrompng($temp_Image1);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($temp_Image1);
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($temp_Image1);
            break;
    }

    if ($image === false) {
        echo "<script>alert('Failed to process image. Please try a different file.');</script>";
        exit();
    }

    // Save as JPG with 90% quality
    if (imagejpeg($image, $destination, 90)) {
        imagedestroy($image); // Free memory

        $stmt = $conn->prepare("INSERT INTO `products`
            (`product_title`, `product_description`, `product_keywords`, `category_id`, `brand_id`,
             `product_image1`, `product_price`, `date`, `status`)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)");

        if ($stmt === false) {
            echo "<script>alert('Prepare failed: " . addslashes($conn->error) . "');</script>";
            exit();
        }

        $stmt->bind_param(
            "sssissds",
            $product_Title,
            $product_Desc,
            $product_Key,
            $product_Cat,
            $product_Brand,
            $new_filename,
            $product_Price,
            $product_Status
        );

        if ($stmt->execute()) {
            echo "<script>alert('Successfully inserted the product');</script>";
        } else {
            echo "<script>alert('Database error: " . addslashes($stmt->error) . "');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Image conversion failed. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .form-container {
            max-width: 700px;
            margin: 30px auto;
            padding: 2rem;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            font-size: 1.8rem;
            color: #007bff;
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        .form-label {
            font-weight: 500;
            color: #495057;
        }
        .form-control, .form-select {
            border: 1px solid #ced4da;
            border-radius: 8px;
            padding: 10px 12px;
        }
        .btn-info {
            background-color: #007bff;
            border: none;
            padding: 10px 24px;
            font-size: 1.1rem;
            border-radius: 8px;
            width: 100%;
        }
        .btn-info:hover {
            background-color: #0056b3;
        }
        .alert-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1><i class="fas fa-plus-circle me-2"></i>Insert Products</h1>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>All images will be automatically converted to JPG format
            </div>
            
            <form method="post" action="" enctype="multipart/form-data">
                <!-- Title -->
                <div class="form-outline mb-4">
                    <label for="product_title" class="form-label">Product Title</label>
                    <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Enter Product Title" autocomplete="off" required>
                </div>

                <!-- Description -->
                <div class="form-outline mb-4">
                    <label for="description" class="form-label">Product Description</label>
                    <input type="text" name="description" id="description" class="form-control" placeholder="Enter Product Description" autocomplete="off" required>
                </div>

                <!-- Keywords -->
                <div class="form-outline mb-4">
                    <label for="product_keywords" class="form-label">Product Keywords</label>
                    <input type="text" name="product_keywords" id="product_keywords" class="form-control" placeholder="Enter Product Keywords" autocomplete="off" required>
                </div>

                <!-- Categories -->
                <div class="form-outline mb-4">
                    <label class="form-label">Select Category</label>
                    <select name="product_category" class="form-select" required>
                        <option value="">Select Category</option>
                        <?php
                        $select_categories = "SELECT * FROM `categories`";
                        $result_select = mysqli_query($conn, $select_categories);
                        while ($row_data = mysqli_fetch_assoc($result_select)) {
                            $Category_Title = $row_data['category_title'];
                            $Category_Id = $row_data['category_id'];
                            echo "<option value='$Category_Id'>$Category_Title</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Brands -->
                <div class="form-outline mb-4">
                    <label class="form-label">Select Brand</label>
                    <select name="product_brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php
                        $select_brands = "SELECT * FROM `brands`";
                        $result_select = mysqli_query($conn, $select_brands);
                        while ($row_data = mysqli_fetch_assoc($result_select)) {
                            $Brand_Title = $row_data['brand_title'];
                            $Brand_Id = $row_data['brand_id'];
                            echo "<option value='$Brand_Id'>$Brand_Title</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Image 1 -->
                <div class="form-outline mb-4">
                    <label for="product_image1" class="form-label">Product Image</label>
                    <input type="file" name="product_image1" id="product_image1" class="form-control" accept="image/*" required>
                    <small class="text-muted">Supported formats: JPEG, PNG, GIF, WEBP (will be converted to JPG)</small>
                </div>

                <!-- Price -->
                <div class="form-outline mb-4">
                    <label for="product_price" class="form-label">Product Price</label>
                    <input type="number" step="0.01" name="product_price" id="product_price" class="form-control" placeholder="Enter Product Price" autocomplete="off" required>
                </div>

                <!-- Submit -->
                <div class="form-outline mb-4 text-center">
                    <input type="submit" name="insert_product" class="btn btn-info px-5" value="Insert Product">
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>