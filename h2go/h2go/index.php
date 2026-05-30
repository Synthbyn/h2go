<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Redirect based on role
if ($_SESSION['role'] == 'Admin') {
    header("Location: admin_dashboard.php");
} elseif ($_SESSION['role'] == 'Staff') {
    header("Location: staff_dashboard.php");
} elseif ($_SESSION['role'] == 'Delivery Personnel') {
    header("Location: delivery_dashboard.php");
} else {
    header("Location: customer_dashboard.php");
}
exit();
?>