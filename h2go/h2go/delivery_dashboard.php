<?php
session_start();
include 'db.php';
check_login();
check_role('Delivery Personnel');

// Get delivery statistics
$pending = $conn->query("SELECT COUNT(*) as count FROM deliveries WHERE delivery_staff_id='{$_SESSION['user_id']}' AND delivery_status='Pending'")->fetch_assoc()['count'];
$on_way = $conn->query("SELECT COUNT(*) as count FROM deliveries WHERE delivery_staff_id='{$_SESSION['user_id']}' AND delivery_status='On the Way'")->fetch_assoc()['count'];
$delivered = $conn->query("SELECT COUNT(*) as count FROM deliveries WHERE delivery_staff_id='{$_SESSION['user_id']}' AND delivery_status='Delivered'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Dashboard - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>🚚 My Deliveries</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $pending; ?></h3>
                <p>Pending</p>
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

        <?php
        // Get my deliveries
        $my_deliveries = $conn->query("SELECT d.*, o.quantity, c.name, c.contact_number, c.address 
                                       FROM deliveries d 
                                       JOIN orders o ON d.order_id = o.id 
                                       JOIN customers c ON o.customer_id = c.id 
                                       WHERE d.delivery_staff_id='{$_SESSION['user_id']}' 
                                       ORDER BY d.scheduled_date ASC");
        ?>

        <h2 style="margin-top: 30px;">📋 My Assigned Deliveries</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Address</th>
                    <th>Quantity</th>
                    <th>Scheduled</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($del = $my_deliveries->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $del['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($del['name']); ?></td>
                        <td><?php echo htmlspecialchars($del['address']); ?></td>
                        <td><?php echo $del['quantity']; ?> gal</td>
                        <td><?php echo format_date($del['scheduled_date']); ?></td>
                        <td><span class="status status-<?php echo strtolower($del['delivery_status']); ?>"><?php echo $del['delivery_status']; ?></span></td>
                        <td>
                            <a href="mark_delivery_complete.php?delivery_id=<?php echo $del['id']; ?>" class="btn btn-sm btn-primary">Update</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>