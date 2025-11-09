<?php
include('../includes/connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Categories - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SnapCart Admin</a>
            <span class="navbar-text">View Categories</span>
        </div>
    </nav>

    <!-- Page Title -->
    <div class="bg-light py-3 mb-4 text-center">
        <h3>All Categories</h3>
    </div>

    <!-- Categories Table -->
    <div class="container-fluid px-4">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Title</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $get_categories = "SELECT * FROM `categories` ORDER BY category_id DESC";
                $result = mysqli_query($conn, $get_categories);
                $num = 1;

                if (mysqli_num_rows($result) == 0) {
                    echo "<tr><td colspan='3' class='text-muted'>No categories found.</td></tr>";
                } else {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['category_id'];
                        $title = htmlspecialchars($row['category_title']);

                        echo "
                        <tr>
                            <td>$num</td>
                            <td><strong>$title</strong></td>
                            <td>
                                <div class='d-flex justify-content-center gap-2'>
                                    <a href='index.php?edit_category=$id' class='btn btn-sm btn-warning'>
                                        <i class='fas fa-edit'></i> Edit
                                    </a>
                                    <a href='index.php?delete_category=$id' class='btn btn-sm btn-danger'>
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