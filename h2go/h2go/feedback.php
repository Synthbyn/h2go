<?php
session_start();
include 'db.php';
check_login();
check_role('Customer');

$order_id = (int)$_GET['order_id'];
$error = '';
$success = '';

// Get customer
$sql = "SELECT * FROM customers WHERE user_id='{$_SESSION['user_id']}'";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();

// Verify order exists and belongs to customer
$order = $conn->query("SELECT * FROM orders WHERE id='$order_id' AND customer_id='{$customer['id']}'")->fetch_assoc();
if (!$order) {
    die("<script>alert('Order not found!'); window.location='order_history.php';</script>");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = (int)$_POST['rating'];
    $comments = sanitize($_POST['comments']);

    if ($rating < 1 || $rating > 5) {
        $error = "Rating must be between 1 and 5!";
    } else {
        $sql = "INSERT INTO feedback (customer_id, order_id, rating, comments)
                VALUES ('{$customer['id']}', '$order_id', '$rating', '$comments')";
        
        if ($conn->query($sql)) {
            $success = "Thank you for your feedback!";
            header("Refresh: 2; url=order_history.php");
        } else {
            $error = "Failed to submit feedback!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - H2Go Water System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>⭐ Feedback for Order #<?php echo $order_id; ?></h1>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="form-container" style="max-width: 500px;">
            <form method="POST">
                <div class="form-group">
                    <label>Quantity: <?php echo $order['quantity']; ?> gallons</label>
                </div>

                <div class="form-group">
                    <label>Rating (1-5 stars)</label>
                    <div class="rating-select">
                        <select name="rating" required>
                            <option value="">Select Rating</option>
                            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                            <option value="4">⭐⭐⭐⭐ Good</option>
                            <option value="3">⭐⭐⭐ Average</option>
                            <option value="2">⭐⭐ Poor</option>
                            <option value="1">⭐ Very Poor</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Comments</label>
                    <textarea name="comments" placeholder="Tell us about your experience..." rows="5"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Submit Feedback</button>
                <a href="order_history.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>