<?php
session_start();
include 'db.php';
check_login();
check_role('Delivery Personnel');

$delivery_id = (int)$_GET['delivery_id'];
$success = '';
$error = '';

// Get delivery
$delivery = $conn->query("SELECT * FROM deliveries WHERE id='$delivery_id' AND delivery_staff_id='{$_SESSION['user_id']}'")->fetch_assoc();
if (!$delivery) {
    die("<script>alert('Delivery not found!'); window.location='delivery_dashboard.php';</script>");
}

// Get order
$order = $conn->query("SELECT * FROM orders WHERE id='{$delivery['order_id']}'")->fetch_assoc();
$customer = $conn->query("SELECT * FROM customers WHERE id='{$order['customer_id']}'")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = sanitize($_POST['status']);
    $proof_file = '';

    // Handle file upload
    if ($status == 'Delivered' && isset($_FILES['proof_of_delivery']) && $_FILES['proof_of_delivery']['size'] > 0) {
        $target_dir = "uploads/proofs/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES['proof_of_delivery']['name']);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES['proof_of_delivery']['tmp_name'], $target_file)) {
            $proof_file = $filename;
        }
    }

    $sql = "UPDATE deliveries SET delivery_status='$status'";
    if ($status == 'Delivered') {
        $sql .= ", actual_delivery_date=NOW()";
        if ($proof_file) {
            $sql .= ", proof_of_delivery='$proof_file'";
        }
    }
    $sql .= " WHERE id='$delivery_id'";

    if ($conn->query($sql)) {
        // Update order status
        $conn->query("UPDATE orders SET status='$status' WHERE id='{$delivery['order_id']}'");
        $success = "Delivery updated successfully!";
        header("Refresh: 2; url=delivery_dashboard.php");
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
    <title>Mark Delivery Complete - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>📦 Mark Delivery Complete</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container" style="max-width: 600px;">
            <div class="info-card">
                <h3>Delivery Information</h3>
                <p><strong>Customer:</strong> <?php echo htmlspecialchars($customer['name']); ?></p>
                <p><strong>Contact:</strong> <?php echo htmlspecialchars($customer['contact_number']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($customer['address']); ?></p>
                <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
                <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?> gallons</p>
                <p><strong>Special Instructions:</strong> <?php echo htmlspecialchars($order['special_instructions']); ?></p>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Delivery Status</label>
                    <select name="status" required>
                        <option value="Pending" <?php echo $delivery['delivery_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="On the Way" <?php echo $delivery['delivery_status'] == 'On the Way' ? 'selected' : ''; ?>>On the Way</option>
                        <option value="Delivered" <?php echo $delivery['delivery_status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Proof of Delivery (Photo)</label>
                    <input type="file" name="proof_of_delivery" accept="image/*" required>
                    <small>Upload a photo as proof of delivery when marking as Delivered</small>
                </div>

                <button type="submit" class="btn btn-primary">Update Status</button>
                <a href="delivery_dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>