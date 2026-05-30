<?php
session_start();
include 'db.php';
check_login();
check_role('Customer');

$order_id = (int)$_GET['order_id'];

// Get customer
$customer_sql = "SELECT * FROM customers WHERE user_id='{$_SESSION['user_id']}'";
$customer = $conn->query($customer_sql)->fetch_assoc();

// Get order
$order = $conn->query("SELECT * FROM orders WHERE id='$order_id' AND customer_id='{$customer['id']}'")->fetch_assoc();
if (!$order) {
    die("<script>alert('Order not found!'); window.location='order_history.php';</script>");
}

// Get transaction
$transaction = $conn->query("SELECT * FROM transactions WHERE order_id='$order_id'")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .receipt {
            max-width: 400px;
            border: 2px solid #333;
            padding: 20px;
            margin: 20px auto;
            font-family: monospace;
            text-align: center;
        }
        .receipt h2 { margin-bottom: 10px; }
        .receipt .divider { border-bottom: 1px dashed #000; margin: 10px 0; }
        .receipt .item { text-align: left; margin: 10px 0; }
        .receipt .total { font-weight: bold; font-size: 18px; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="receipt">
            <h2>🚰 H2GO</h2>
            <p>Water Refilling System</p>
            <div class="divider"></div>

            <p><strong>Order Receipt</strong></p>
            <p>Receipt #: <?php echo $transaction['receipt_number']; ?></p>
            <p>Date: <?php echo format_date($transaction['created_at']); ?></p>

            <div class="divider"></div>

            <div class="item">
                <strong>Customer:</strong> <?php echo htmlspecialchars($customer['name']); ?>
            </div>
            <div class="item">
                <strong>Order ID:</strong> #<?php echo $order_id; ?>
            </div>
            <div class="item">
                <strong>Quantity:</strong> <?php echo $order['quantity']; ?> Gallons
            </div>
            <div class="item">
                <strong>Price/Gallon:</strong> ₱60.00
            </div>

            <div class="divider"></div>

            <div class="item">
                <strong>Total Amount:</strong> ₱<?php echo number_format($transaction['amount'], 2); ?>
            </div>
            <div class="item">
                <strong>Payment Method:</strong> <?php echo $order['payment_mode']; ?>
            </div>
            <div class="item">
                <strong>Status:</strong> <?php echo $transaction['payment_status']; ?>
            </div>

            <div class="divider"></div>

            <p>Delivery Date: <?php echo format_date($order['delivery_date']); ?></p>
            <p>Delivery Status: <?php echo $order['status']; ?></p>

            <div class="divider"></div>

            <p style="font-size: 12px;">Thank you for your business!</p>

            <button onclick="window.print()" class="btn btn-primary" style="margin-top: 20px;">🖨️ Print Receipt</button>
            <a href="order_history.php" class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>
</body>
</html>