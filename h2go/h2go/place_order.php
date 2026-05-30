<?php
session_start();
include 'db.php';
check_login();
check_role('Customer');

$error = '';
$success = '';

// Get customer
$sql = "SELECT * FROM customers WHERE user_id='{$_SESSION['user_id']}'";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quantity = (int)sanitize($_POST['quantity']);
    $delivery_date = sanitize($_POST['delivery_date']);
    $special_instructions = sanitize($_POST['special_instructions']);

    if ($quantity <= 0) {
        $error = "Quantity must be greater than 0!";
    } elseif (empty($delivery_date)) {
        $error = "Delivery date is required!";
    } else {
        // Create order
        $sql = "INSERT INTO orders (customer_id, quantity, delivery_date, payment_mode, special_instructions, status)
                VALUES ('{$customer['id']}', '$quantity', '$delivery_date', 'Cash on Delivery', '$special_instructions', 'Pending')";
        
        if ($conn->query($sql)) {
            $order_id = $conn->insert_id;
            $amount = $quantity * 60; // ₱60 per gallon
            
            // Create transaction
            $receipt = generate_receipt();
            $sql_trans = "INSERT INTO transactions (order_id, amount, receipt_number, payment_status)
                         VALUES ('$order_id', '$amount', '$receipt', 'Pending')";
            $conn->query($sql_trans);
            
            $success = "Order placed successfully! Order ID: $order_id";
            header("Refresh: 2; url=order_history.php");
        } else {
            $error = "Failed to place order!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>🚚 Place Your Water Refill Order</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" id="orderForm">
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" value="<?php echo htmlspecialchars($customer['name']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Quantity (Gallons)</label>
                    <input type="number" name="quantity" min="1" max="100" required>
                    <small>₱60 per gallon</small>
                </div>

                <div class="form-group">
                    <label>Delivery Date & Time</label>
                    <input type="datetime-local" name="delivery_date" required>
                </div>

                <div class="form-group">
                    <label>Special Instructions</label>
                    <textarea name="special_instructions" placeholder="e.g., Leave at gate, Ring doorbell twice"></textarea>
                </div>

                <div class="form-group">
                    <label>Payment Mode</label>
                    <input type="text" value="Cash on Delivery" disabled>
                </div>

                <button type="submit" class="btn btn-primary">Place Order</button>
                <a href="customer_dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>