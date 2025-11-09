<?php
session_start();  // For potential redirects
include('includes/connect.php');  // Your DB connection

$error = '';

if (isset($_POST['register'])) {
    $user_name = trim($_POST['user_name']);
    $user_email = trim($_POST['user_email']);
    $user_password = $_POST['user_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($user_name) || empty($user_email) || empty($user_password)) {
        $error = 'All fields are required';
    } elseif ($user_password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email';
    } else {
        // Check if email exists (prepared statement for security)
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE user_email = ?");
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Email already registered';
        } else {
            // Hash password and insert
            $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);
            $insert_stmt = $conn->prepare("INSERT INTO users (user_name, user_email, user_password) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("sss", $user_name, $user_email, $hashed_password);
            if ($insert_stmt->execute()) {
                echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
            } else {
                $error = 'Registration failed: ' . $insert_stmt->error;
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - SnapCart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background: #f8f9fa; padding: 50px; } .form-container { max-width: 400px; margin: auto; } </style>
</head>
<body>
    <div class="container form-container">
        <h2 class="text-center">Register</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3"><input type="text" name="user_name" class="form-control" placeholder="Name" required></div>
            <div class="mb-3"><input type="email" name="user_email" class="form-control" placeholder="Email" required></div>
            <div class="mb-3"><input type="password" name="user_password" class="form-control" placeholder="Password" required></div>
            <div class="mb-3"><input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required></div>
            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
        </form>
        <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>