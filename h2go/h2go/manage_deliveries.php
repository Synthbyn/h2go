<?php
session_start();
include 'db.php';
check_login();
check_role('Staff');

// Get all deliveries
$deliveries = $conn->query("SELECT d.*, o.id as order_id, o.quantity, c.name, c.contact_number, c.address, u.username 
                            FROM deliveries d 
                            JOIN orders o ON d.order_id = o.id 
                            JOIN customers c ON o.customer_id = c.id 
                            JOIN users u ON d.delivery_staff_id = u.id 
                            ORDER BY d.scheduled_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Deliveries - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>🚚 Manage Deliveries</h1>

        <a href="staff_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>

        <table class="table">
            <thead>
                <tr>
                    <th>Delivery ID</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Staff</th>
                    <th>Scheduled Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($delivery = $deliveries->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $delivery['id']; ?></td>
                        <td>#<?php echo $delivery['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($delivery['name']); ?></td>
                        <td><?php echo htmlspecialchars($delivery['username']); ?></td>
                        <td><?php echo format_date($delivery['scheduled_date']); ?></td>
                        <td><span class="status status-<?php echo strtolower($delivery['delivery_status']); ?>"><?php echo $delivery['delivery_status']; ?></span></td>
                        <td>
                            <a href="update_delivery_status.php?delivery_id=<?php echo $delivery['id']; ?>" class="btn btn-sm btn-primary">Details</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>