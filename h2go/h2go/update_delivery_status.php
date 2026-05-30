<?php
session_start();
include 'db.php';
check_login();
check_role('Staff');

$delivery_id = (int)$_GET['delivery_id'];
$success = '';
$error = '';

// Get delivery
$delivery = $conn->query("SELECT * FROM deliveries WHERE id='$delivery_id'")->fetch_assoc();
if (!$delivery) {
    die("<script>alert('Delivery not found!'); window.location='manage_deliveries.php';</script>");
}

// Get order details
$order = $conn->query("SELECT * FROM orders WHERE id='{$delivery['order_id']}'")->fetch_assoc();

// Get customer details
$customer = $conn->query("SELECT * FROM customers WHERE id='{$order['customer_id']}'")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = sanitize($_POST['status']);
    $notes = sanitize($_POST['notes']);
    
    $sql = "UPDATE deliveries SET delivery_status='$status', notes='$notes'";
    if ($status == 'Delivered') {
        $sql .= ", actual_delivery_date=NOW()";
    }
    $sql .= " WHERE id='$delivery_id'";
    
    if ($conn->query($sql)) {
        // Update order status
        $conn->query("UPDATE orders SET status='$status' WHERE id='{$delivery['order_id']}'");
        $success = "Delivery status updated!";
        header("Refresh: 2; url=manage_deliveries.php");
    } else {
        $error = "Failed to update!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Delivery - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>🚚 Update Delivery Status</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container" style="max-width: 600px;">
            <div class="info-card">
                <h3>Delivery Details</h3>
                <p><strong>Customer:</strong> <?php echo htmlspecialchars($customer['name']); ?></p>
                <p><strong>Contact:</strong> <?php echo htmlspecialchars($customer['contact_number']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($customer['address']); ?></p>
                <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?> gallons</p>
                <p><strong>Scheduled Date:</strong> <?php echo format_date($delivery['scheduled_date']); ?></p>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Pending" <?php echo $delivery['delivery_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="On the Way" <?php echo $delivery['delivery_status'] == 'On the Way' ? 'selected' : ''; ?>>On the Way</option>
                        <option value="Delivered" <?php echo $delivery['delivery_status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" placeholder="Add any delivery notes..."><?php echo htmlspecialchars($delivery['notes']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Status</button>
                <a href="manage_deliveries.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>