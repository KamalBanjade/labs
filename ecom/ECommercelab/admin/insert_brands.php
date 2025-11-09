<?php
include('../includes/connect.php');

if (isset($_POST['Insert_brands'])) {
    $brand_title = $_POST['brand_title'];

    // Select from database
    $select_query = "SELECT * FROM `brands` WHERE brand_title='$brand_title'";
    $result_select = mysqli_query($conn, $select_query);

    if (!$result_select) {
        die("Query failed: " . mysqli_error($conn));
    }

    $number = mysqli_num_rows($result_select);
    if ($number > 0) {
        echo "<script>alert('Brand already exists in database')</script>";
    } else {
        $insert_query = "INSERT INTO `brands`(`brand_title`) VALUES ('$brand_title')";
        $result = mysqli_query($conn, $insert_query);

        if ($result) {
            echo "<script>alert('Brand has been inserted successfully')</script>";
        } else {
            die("Insert failed: " . mysqli_error($conn));
        }
    }
}
?>

<!-- UI-Only Enhanced Form -->
<div class="container mt-4">
    <h2 class="text-center mb-4">Insert Brands</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form action="" method="post" class="border rounded p-4 bg-white shadow-sm">
                <div class="input-group mb-3">
                    <span class="input-group-text bg-info text-white" id="basic-addon1">
                        <i class="fa-solid fa-tag"></i>
                    </span>
                    <input type="text" class="form-control" name="brand_title" placeholder="Insert Brands" aria-label="Brand" aria-describedby="basic-addon1" required>
                </div>

                <div class="text-center">
                    <input type="submit" class="btn btn-info text-white px-5 py-2" name="Insert_brands" value="Insert Brands">
                </div>
            </form>
        </div>
    </div>
</div>