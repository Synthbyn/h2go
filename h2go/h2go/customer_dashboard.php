<?php
session_start();
include 'db.php';
check_login();
check_role('Customer');

// Get customer info
$sql = "SELECT * FROM customers WHERE user_id='{$_SESSION['user_id']}'";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();

// Get order statistics
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE customer_id='{$customer['id']}' AND status='Pending'")->fetch_assoc()['count'];
$delivered_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE customer_id='{$customer['id']}' AND status='Delivered'")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE customer_id='{$customer['id']}'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>📊 Customer Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_orders; ?></h3>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $pending_orders; ?></h3>
                <p>Pending Orders</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $delivered_orders; ?></h3>
                <p>Delivered Orders</p>
            </div>
        </div>

        <div class="dashboard-actions">
            <a href="place_order.php" class="btn btn-primary">📦 Place New Order</a>
            <a href="order_history.php" class="btn btn-info">📋 View Order History</a>
            <a href="view_feedback.php" class="btn btn-warning">⭐ My Feedback</a>
        </div>

        <div class="info-card">
            <h3>Your Profile</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($customer['name']); ?></p>
            <p><strong>Contact:</strong> <?php echo htmlspecialchars($customer['contact_number']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($customer['address']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($customer['email']); ?></p>
        </div>
    </div>
</body>
</html>