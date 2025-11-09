<?php
include('../includes/connect.php');
if (isset($_POST['Insert_cat'])) {
    $category_title = $_POST['cat_title'];

    // Note: Table name typo (`cateogries`) preserved as in original
    $select_query = "SELECT * FROM `cateogries` WHERE category_title='$category_title';";
    $result_select = mysqli_query($conn, $select_query);
    $number = mysqli_num_rows($result_select);

    if ($number > 0) {
        echo "<script>alert('Categories already exist in database')</script>";
    } else {
        $insert_query = "INSERT INTO `cateogries`(`category_title`) VALUES ('$category_title')";
        $result = mysqli_query($conn, $insert_query);
        if ($result) {
            echo "<script>alert('Categories has been inserted successfully')</script>";
        }
    }
}
?>

<!-- UI-Only Enhancements -->
<div class="container mt-4">
    <h2 class="text-center mb-4">Insert Categories</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form action="" method="post" class="border rounded p-4 bg-white shadow-sm">
                <div class="input-group mb-3">
                    <span class="input-group-text bg-info text-white" id="basic-addon1">
                        <i class="fa-solid fa-receipt"></i>
                    </span>
                    <input type="text" class="form-control" name="cat_title" placeholder="Insert Categories" aria-label="Category" aria-describedby="basic-addon1" required>
                </div>

                <div class="text-center">
                    <input type="submit" class="btn btn-info text-white px-5 py-2" name="Insert_cat" value="Insert Categories">
                </div>
            </form>
        </div>
    </div>
</div>