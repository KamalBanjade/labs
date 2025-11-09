<?php
session_start();
include('includes/connect.php');

$error = '';

if (isset($_POST['login'])) {
    $user_email = trim($_POST['user_email']);
    $user_password = $_POST['user_password'];

    if (empty($user_email) || empty($user_password)) {
        $error = 'All fields required';
    } else {
        // Fetch user (prepared statement)
        $stmt = $conn->prepare("SELECT user_id, user_name, user_password FROM users WHERE user_email = ?");
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($user_id, $user_name, $hashed_password);
            $stmt->fetch();
            if (password_verify($user_password, $hashed_password)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $user_name;
                header('Location: index.php');  // Redirect to home
                exit();
            } else {
                $error = 'Invalid password';
            }
        } else {
            $error = 'Email not found';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SnapCart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background: #f8f9fa; padding: 50px; } .form-container { max-width: 400px; margin: auto; } </style>
</head>
<body>
    <div class="container form-container">
        <h2 class="text-center">Login</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3"><input type="email" name="user_email" class="form-control" placeholder="Email" required></div>
            <div class="mb-3"><input type="password" name="user_password" class="form-control" placeholder="Password" required></div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3">New user? <a href="register.php">Register</a></p>
    </div>
</body>
</html>