<?php
session_start();
include 'db.php';
check_login();
check_role('Admin');

// Get statistics
$total_customers = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_delivered = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='Delivered'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE payment_status='Paid'")->fetch_assoc()['total'];
$avg_rating = $conn->query("SELECT AVG(rating) as avg FROM feedback")->fetch_assoc()['avg'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>📊 Admin Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_customers; ?></h3>
                <p>Total Customers</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_orders; ?></h3>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_delivered; ?></h3>
                <p>Delivered Orders</p>
            </div>
            <div class="stat-card">
                <h3>₱<?php echo number_format($total_revenue, 2); ?></h3>
                <p>Total Revenue</p>
            </div>
            <div class="stat-card">
                <h3><?php echo round($avg_rating, 2); ?>/5</h3>
                <p>Avg Customer Rating</p>
            </div>
        </div>

        <div class="dashboard-actions">
            <a href="manage_orders.php" class="btn btn-primary">📦 Manage Orders</a>
            <a href="manage_deliveries.php" class="btn btn-info">🚚 Manage Deliveries</a>
            <a href="sales_report.php" class="btn btn-success">📈 Sales Report</a>
            <a href="view_feedback.php" class="btn btn-warning">⭐ View Feedback</a>
        </div>
    </div>
</body>
</html>