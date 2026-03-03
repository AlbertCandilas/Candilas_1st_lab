<?php
session_start();
if (isset($_SESSION['username'])) { header("Location: index.php"); exit(); }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Default Login
    if ($username === "admin" && $password === "admin") {
        $_SESSION['username'] = "ADMIN";
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="main-wrapper">
    <div class="container" style="max-width: 450px;">
        <div class="dashboard-header">
            <h1>Login Form</h1>
            <p style="color: #6b7280;">Sign in to manage records</p>
        </div>

        <?php if ($error != ""): ?>
            <div style="background: #fef2f2; color: #dc2626; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-size: 14px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form-container">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Enter username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn-submit">Sign In</button>
        </form>
    </div>
</div>
</body>
</html>