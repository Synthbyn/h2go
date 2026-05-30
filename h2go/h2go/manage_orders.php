<?php
session_start();
include 'db.php';
check_login();
check_role('Staff');

$success = '';
$error = '';

// Get all users with Delivery Personnel role
$delivery_staff = $conn->query("SELECT * FROM users WHERE role='Delivery Personnel'");

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    $sql = "UPDATE orders SET status='$status' WHERE id='$order_id'";
    if ($conn->query($sql)) {
        $success = "Order status updated!";
    }
}

// Handle delivery staff assignment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_staff'])) {
    $order_id = (int)$_POST['order_id'];
    $staff_id = (int)$_POST['delivery_staff_id'];
    $delivery_date = sanitize($_POST['scheduled_date']);
    
    $sql = "UPDATE orders SET delivery_staff_id='$staff_id' WHERE id='$order_id'";
    if ($conn->query($sql)) {
        // Create delivery record
        $sql_delivery = "INSERT INTO deliveries (order_id, delivery_staff_id, scheduled_date)
                         VALUES ('$order_id', '$staff_id', '$delivery_date')";
        $conn->query($sql_delivery);
        $success = "Delivery staff assigned!";
    }
}

// Get all orders
$orders = $conn->query("SELECT o.*, c.name, c.contact_number, c.address 
                        FROM orders o 
                        JOIN customers c ON o.customer_id = c.id 
                        ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>📦 Manage Orders</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <a href="staff_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>

        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Quantity</th>
                    <th>Delivery Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['name']); ?></td>
                        <td><?php echo $order['quantity']; ?> gal</td>
                        <td><?php echo format_date($order['delivery_date']); ?></td>
                        <td><span class="status status-<?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="">Change Status</option>
                                    <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="On the Way" <?php echo $order['status'] == 'On the Way' ? 'selected' : ''; ?>>On the Way</option>
                                    <option value="Delivered" <?php echo $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                            <?php if (!$order['delivery_staff_id']): ?>
                                <button onclick="showAssignForm(<?php echo $order['id']; ?>)" class="btn btn-sm btn-warning">Assign Staff</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <!-- Hidden form for assigning staff -->
                    <tr id="assign-form-<?php echo $order['id']; ?>" style="display:none;">
                        <td colspan="6">
                            <form method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="assign_staff" value="1">
                                <select name="delivery_staff_id" required>
                                    <option value="">Select Delivery Staff</option>
                                    <?php 
                                    $conn->query("SELECT * FROM users WHERE role='Delivery Personnel'");
                                    $staff_result = $conn->query("SELECT * FROM users WHERE role='Delivery Personnel'");
                                    while ($staff = $staff_result->fetch_assoc()): 
                                    ?>
                                        <option value="<?php echo $staff['id']; ?>"><?php echo htmlspecialchars($staff['username']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                                <input type="datetime-local" name="scheduled_date" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                                <button type="submit" class="btn btn-sm btn-primary">Assign</button>
                                <button type="button" onclick="hideAssignForm(<?php echo $order['id']; ?>)" class="btn btn-sm btn-secondary">Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script src="js/script.js"></script>
</body>
</html>