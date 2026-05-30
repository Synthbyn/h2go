<?php
session_start();
include 'db.php';
check_login();
check_role('Customer');

// Get customer
$sql = "SELECT * FROM customers WHERE user_id='{$_SESSION['user_id']}'";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();

// Get all orders
$sql = "SELECT * FROM orders WHERE customer_id='{$customer['id']}' ORDER BY created_at DESC";
$orders_result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>📋 Your Order History</h1>

        <a href="customer_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>

        <?php if ($orders_result->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Quantity</th>
                        <th>Delivery Date</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                        <?php
                        $orderID = $order['id'];
                        $sql = "SELECT * FROM transactions WHERE order_id={$orderID}";
                        $trans = $conn->query($sql)->fetch_assoc();
                        
                        $sql = "SELECT * FROM feedback WHERE order_id={$orderID}";

                        $feedback = $conn->query($sql);
                        $feedback = $feedback->fetch_assoc();
                        ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo $order['quantity']; ?> gal</td>
                            <td><?php echo format_date($order['delivery_date']); ?></td>
                            <td>
                                <span class="status status-<?php echo strtolower($order['status']); ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </td>
                            <td>₱<?php echo number_format($trans['amount'],2); ?></td>
                            <td>
                                <a href="transaction_receipt.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">Receipt</a>
                                <?php if ($order['status'] == 'Delivered' && !$feedback): ?>
                                    <a href="feedback.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-warning">Feedback</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">You have no orders yet. <a href="place_order.php">Place your first order</a></div>
        <?php endif; ?>
    </div>
</body>
</html>