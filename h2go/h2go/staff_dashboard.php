<?php
session_start();
include 'db.php';
check_login();
check_role('Staff');

// Get statistics
$pending = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='Pending'")->fetch_assoc()['count'];
$on_way = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='On the Way'")->fetch_assoc()['count'];
$delivered = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='Delivered'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>📊 Staff Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $pending; ?></h3>
                <p>Pending Orders</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $on_way; ?></h3>
                <p>On the Way</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $delivered; ?></h3>
                <p>Delivered</p>
            </div>
        </div>

        <div class="dashboard-actions">
            <a href="manage_orders.php" class="btn btn-primary">📦 Manage Orders</a>
            <a href="manage_deliveries.php" class="btn btn-info">🚚 Manage Deliveries</a>
        </div>
    </div>
</body>
</html>