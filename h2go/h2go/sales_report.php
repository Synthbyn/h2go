<?php
session_start();
include 'db.php';
check_login();
check_role('Admin');

$report_type = $_GET['type'] ?? 'daily';
$date = $_GET['date'] ?? date('Y-m-d');

// Get data based on report type
if ($report_type == 'daily') {
    $sales = $conn->query("SELECT SUM(amount) as total, COUNT(*) as orders 
                           FROM transactions 
                           WHERE DATE(created_at)='$date' AND payment_status='Paid'");
} elseif ($report_type == 'monthly') {
    $month = $_GET['month'] ?? date('Y-m');
    $sales = $conn->query("SELECT SUM(amount) as total, COUNT(*) as orders 
                           FROM transactions 
                           WHERE DATE_FORMAT(created_at, '%Y-%m')='$month' AND payment_status='Paid'");
}

$result = $sales->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - H2Go</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>📈 Sales Report</h1>

        <div style="margin-bottom: 20px;">
            <a href="?type=daily&date=<?php echo date('Y-m-d'); ?>" class="btn <?php echo $report_type == 'daily' ? 'btn-primary' : 'btn-secondary'; ?>">Daily Report</a>
            <a href="?type=monthly&month=<?php echo date('Y-m'); ?>" class="btn <?php echo $report_type == 'monthly' ? 'btn-primary' : 'btn-secondary'; ?>">Monthly Report</a>
        </div>

        <div class="report-card" style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 10px;">
            <h2><?php echo $report_type == 'daily' ? 'Daily Report - ' . $date : 'Monthly Report - ' . $_GET['month']; ?></h2>
            <h3 style="font-size: 32px; color: #28a745;">₱<?php echo number_format($result['total'], 2); ?></h3>
            <p style="font-size: 18px;">Total Revenue from <?php echo $result['orders']; ?> orders</p>
            <button onclick="window.print()" class="btn btn-primary" style="margin-top: 20px;">🖨️ Print Report</button>
        </div>

        <h3 style="margin-top: 30px;">Transaction Details</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Receipt #</th>
                    <th>Order ID</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($report_type == 'daily') {
                    $trans = $conn->query("SELECT * FROM transactions WHERE DATE(created_at)='$date' AND payment_status='Paid' ORDER BY created_at DESC");
                } else {
                    $month = $_GET['month'];
                    $trans = $conn->query("SELECT * FROM transactions WHERE DATE_FORMAT(created_at, '%Y-%m')='$month' AND payment_status='Paid' ORDER BY created_at DESC");
                }
                while ($t = $trans->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $t['receipt_number']; ?></td>
                        <td>#<?php echo $t['order_id']; ?></td>
                        <td>₱<?php echo number_format($t['amount'], 2); ?></td>
                        <td><?php echo format_date($t['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>