<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    // Query user
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);
   
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $error = $user['username'] . $password;
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];

            // Redirect based on role
            if ($user['role'] == 'Admin') {
                header("Location: admin_dashboard.php");
            } elseif ($user['role'] == 'Staff') {
                header("Location: staff_dashboard.php");
            } elseif ($user['role'] == 'Delivery Personnel') {
                header("Location: delivery_dashboard.php");
            } else {
                header("Location: customer_dashboard.php");
            }
            exit();
        } else {
            $error .= "Invalid password!";
        }
    } else {
        $error = "Username not found!";
    }
}
else if( isset($_SESSION['user_id']) ){
        $id = $_SESSION['user_id'];

     $sql = "SELECT * FROM users WHERE id=$id";
    $result = $conn->query($sql);
   
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
      
          
            if ($user['role'] == 'Admin') {
                header("Location: admin_dashboard.php");
            } elseif ($user['role'] == 'Staff') {
                header("Location: staff_dashboard.php");
            } elseif ($user['role'] == 'Delivery Personnel') {
                header("Location: delivery_dashboard.php");
            } else {
                header("Location: customer_dashboard.php");
            }
            exit();
        } 

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - H2Go Water System</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1>🚰 H2Go Water Refilling</h1>
            <h2>Login</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" action="login.php">
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>

            <hr style="margin: 20px 0;">
            <p style="text-align: center; font-size: 12px; color: #666;">
                <strong>Demo Credentials:</strong><br>
                Admin: admin / password123<br>
                Staff: staff1 / password123<br>
                Delivery: delivery1 / password123<br>
                Customer: customer1 / password123
            </p>
        </div>
    </div>
</body>
</html>