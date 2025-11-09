<?php
include('../includes/connect.php');

// Get product ID from URL
if (isset($_GET['edit_product'])) {
    $edit_id = $_GET['edit_product'];
    
    // Fetch existing product data
    $get_data = "SELECT * FROM `products` WHERE product_id = $edit_id";
    $result = mysqli_query($conn, $get_data);
    $row = mysqli_fetch_assoc($result);
    
    if (!$row) {
        echo "<script>alert('Product not found'); window.location.href='index.php?view_products';</script>";
        exit();
    }
    
    $product_title = $row['product_title'];
    $product_description = $row['product_description'];
    $product_keywords = $row['product_keywords'];
    $category_id = $row['category_id'];
    $brand_id = $row['brand_id'];
    $product_image1 = $row['product_image1'];
    $product_price = $row['product_price'];
}

// Handle form submission
if (isset($_POST['update_product'])) {
    $product_id = $_POST['product_id'];
    $product_Title = trim($_POST['product_title']);
    $product_Desc = trim($_POST['description']);
    $product_Key = trim($_POST['product_keywords']);
    $product_Cat = $_POST['product_category'];
    $product_Brand = $_POST['product_brand'];
    $product_Price = $_POST['product_price'];
    
    // Validate input
    if (empty($product_Title) || empty($product_Desc) || empty($product_Key) ||
        empty($product_Cat) || empty($product_Brand) || empty($product_Price)) {
        echo "<script>alert('Please fill all the fields');</script>";
    } else {
        // Check if new image is uploaded
        if (!empty($_FILES['product_image1']['name'])) {
            $product_Image1 = $_FILES['product_image1']['name'];
            $temp_Image1 = $_FILES['product_image1']['tmp_name'];
            
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['product_image1']['type'];
            
            if (!in_array($file_type, $allowed_types)) {
                echo "<script>alert('Invalid image format. Only JPEG, PNG, GIF, or WEBP allowed.');</script>";
            } else {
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
                        // Check if WebP support is available
                        if (function_exists('imagecreatefromwebp')) {
                            $image = imagecreatefromwebp($temp_Image1);
                        } else {
                            echo "<script>alert('WebP format is not supported on this server. Please use JPEG, PNG, or GIF.');</script>";
                        }
                        break;
                }
                
                if ($image === false) {
                    echo "<script>alert('Failed to process image. Please try a different file.');</script>";
                } else {
                    // Save as JPG with 90% quality
                    if (imagejpeg($image, $destination, 90)) {
                        imagedestroy($image);
                        
                        // Delete old image
                        $old_image_path = $uploadDir . $product_image1;
                        if (file_exists($old_image_path)) {
                            unlink($old_image_path);
                        }
                        
                        // Update with new image
                        $update_query = "UPDATE `products` SET 
                            product_title = ?, 
                            product_description = ?, 
                            product_keywords = ?, 
                            category_id = ?, 
                            brand_id = ?, 
                            product_image1 = ?, 
                            product_price = ? 
                            WHERE product_id = ?";
                        
                        $stmt = $conn->prepare($update_query);
                        $stmt->bind_param("sssissdi", $product_Title, $product_Desc, $product_Key, 
                                        $product_Cat, $product_Brand, $new_filename, $product_Price, $product_id);
                        
                        if ($stmt->execute()) {
                            echo "<script>alert('Product updated successfully with new image!'); window.location.href='index.php?view_products';</script>";
                        } else {
                            echo "<script>alert('Database error: " . addslashes($stmt->error) . "');</script>";
                        }
                        $stmt->close();
                    } else {
                        echo "<script>alert('Image conversion failed. Please try again.');</script>";
                    }
                }
            }
        } else {
            // Update without changing image
            $update_query = "UPDATE `products` SET 
                product_title = ?, 
                product_description = ?, 
                product_keywords = ?, 
                category_id = ?, 
                brand_id = ?, 
                product_price = ? 
                WHERE product_id = ?";
            
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("sssiidi", $product_Title, $product_Desc, $product_Key, 
                            $product_Cat, $product_Brand, $product_Price, $product_id);
            
            if ($stmt->execute()) {
                echo "<script>alert('Product updated successfully!'); window.location.href='index.php?view_products';</script>";
            } else {
                echo "<script>alert('Database error: " . addslashes($stmt->error) . "');</script>";
            }
            $stmt->close();
        }
    }
}
?>

<style>
    .form-container {
        max-width: 700px;
        margin: 0 auto;
        padding: 2rem;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .edit-title {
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
    .btn-update {
        background-color: #007bff;
        border: none;
        padding: 10px 24px;
        font-size: 1.1rem;
        border-radius: 8px;
        color: white;
    }
    .btn-update:hover {
        background-color: #0056b3;
        color: white;
    }
    .btn-secondary {
        padding: 10px 24px;
        font-size: 1.1rem;
        border-radius: 8px;
    }
    .current-image {
        max-width: 150px;
        height: auto;
        border-radius: 8px;
        border: 2px solid #dee2e6;
        padding: 5px;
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

<div class="form-container">
    <h1 class="edit-title"><i class="fas fa-edit me-2"></i>Edit Product</h1>
    
    <form method="post" action="" enctype="multipart/form-data">
        <input type="hidden" name="product_id" value="<?php echo $edit_id; ?>">
        
        <!-- Title -->
        <div class="form-outline mb-4">
            <label for="product_title" class="form-label">Product Title</label>
            <input type="text" name="product_title" id="product_title" class="form-control" 
                   value="<?php echo htmlspecialchars($product_title); ?>" required>
        </div>

        <!-- Description -->
        <div class="form-outline mb-4">
            <label for="description" class="form-label">Product Description</label>
            <input type="text" name="description" id="description" class="form-control" 
                   value="<?php echo htmlspecialchars($product_description); ?>" required>
        </div>

        <!-- Keywords -->
        <div class="form-outline mb-4">
            <label for="product_keywords" class="form-label">Product Keywords</label>
            <input type="text" name="product_keywords" id="product_keywords" class="form-control" 
                   value="<?php echo htmlspecialchars($product_keywords); ?>" required>
        </div>

        <!-- Categories -->
        <div class="form-outline mb-4">
            <label class="form-label">Select Category</label>
            <select name="product_category" class="form-select" required>
                <?php
                $select_categories = "SELECT * FROM `categories`";
                $result_select = mysqli_query($conn, $select_categories);
                while ($row_data = mysqli_fetch_assoc($result_select)) {
                    $Category_Title = $row_data['category_title'];
                    $Category_Id = $row_data['category_id'];
                    $selected = ($Category_Id == $category_id) ? 'selected' : '';
                    echo "<option value='$Category_Id' $selected>$Category_Title</option>";
                }
                ?>
            </select>
        </div>

        <!-- Brands -->
        <div class="form-outline mb-4">
            <label class="form-label">Select Brand</label>
            <select name="product_brand" class="form-select" required>
                <?php
                $select_brands = "SELECT * FROM `brands`";
                $result_select = mysqli_query($conn, $select_brands);
                while ($row_data = mysqli_fetch_assoc($result_select)) {
                    $Brand_Title = $row_data['brand_title'];
                    $Brand_Id = $row_data['brand_id'];
                    $selected = ($Brand_Id == $brand_id) ? 'selected' : '';
                    echo "<option value='$Brand_Id' $selected>$Brand_Title</option>";
                }
                ?>
            </select>
        </div>

        <!-- Current Image -->
        <div class="form-outline mb-4">
            <label class="form-label">Current Image</label>
            <div>
                <img src="./product_images/<?php echo $product_image1; ?>" 
                     alt="Current Product Image" class="current-image">
            </div>
        </div>

        <!-- New Image (Optional) -->
        <div class="form-outline mb-4">
            <label for="product_image1" class="form-label">Change Product Image (Optional)</label>
            <input type="file" name="product_image1" id="product_image1" class="form-control" accept="image/*">
            <small class="text-muted">Leave empty to keep current image. Supported formats: JPEG, PNG, GIF<?php echo function_exists('imagecreatefromwebp') ? ', WEBP' : ''; ?></small>
        </div>

        <!-- Price -->
        <div class="form-outline mb-4">
            <label for="product_price" class="form-label">Product Price</label>
            <input type="number" step="0.01" name="product_price" id="product_price" class="form-control" 
                   value="<?php echo $product_price; ?>" required>
        </div>

        <!-- Buttons -->
        <div class="form-outline mb-4">
            <div class="d-flex gap-3">
                <input type="submit" name="update_product" class="btn btn-update flex-fill" value="Update Product">
                <a href="index.php?view_products" class="btn btn-secondary flex-fill">Cancel</a>
            </div>
        </div>
    </form>
</div>