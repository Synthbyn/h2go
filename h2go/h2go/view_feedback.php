<?php
session_start();
include 'db.php';
check_login();
check_role('Customer', true);

// Get customer
$sql = "SELECT * FROM customers WHERE user_id='{$_SESSION['user_id']}'";
if ($_SESSION['role'] == "Admin") $sql = "SELECT * FROM customers";

$result = $conn->query($sql);
$customer = $result->fetch_assoc();

$sql = "SELECT * FROM feedback WHERE customer_id='{$customer['id']}' ORDER BY created_at DESC";
if ($_SESSION['role'] == "Admin") $sql = "SELECT * FROM feedback";

// Get feedback
$feedback_result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Feedback - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>⭐ My Feedback</h1>
        <?php
        if ($_SESSION['role'] == "Admin") echo '<a href="admin_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>';
        else echo '<a href="customer_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>'
        ?>
        

        <?php if ($feedback_result->num_rows > 0): ?>
            <div class="feedback-list">
                <?php while ($fb = $feedback_result->fetch_assoc()): ?>
                    <div class="feedback-card">
                        <p><strong>Order #<?php echo $fb['order_id']; ?></strong></p>
                        <p class="rating">
                            <?php for ($i = 0; $i < $fb['rating']; $i++): ?>
                                ⭐
                            <?php endfor; ?>
                        </p>
                        <p><?php echo htmlspecialchars($fb['comments']); ?></p>
                        <small><?php echo format_date($fb['created_at']); ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">You haven't submitted any feedback yet.</div>
        <?php endif; ?>
    </div>
</body>
</html>