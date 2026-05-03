<?php
include('../includes/db.php');

// Restrict admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// TOTAL SALES
$result = mysqli_query($conn, "SELECT SUM(total_price) AS total FROM orders");
$row = mysqli_fetch_assoc($result);
$total_sales = $row['total'] ? $row['total'] : 0;

// DAILY SALES
$daily = mysqli_query($conn, "
    SELECT DATE(order_date) as day, SUM(total_price) as total
    FROM orders
    GROUP BY day
    ORDER BY day DESC
");

// MONTHLY SALES
$monthly = mysqli_query($conn, "
    SELECT MONTHNAME(order_date) as month, SUM(total_price) as total
    FROM orders
    GROUP BY month
    ORDER BY month DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between">
        <h2>📊 Sales Report</h2>
        <a href="../index.php" class="btn btn-secondary">Back</a>
    </div>

    <!-- TOTAL -->
    <div class="card mt-3 mb-4">
        <div class="card-body">
            <h4>Total Sales: ₱<?php echo $total_sales; ?></h4>
        </div>
    </div>

    <!-- DAILY -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Daily Sales</div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Date</th>
                    <th>Total</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($daily)): ?>
                <tr>
                    <td><?php echo $row['day']; ?></td>
                    <td>₱<?php echo $row['total']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- MONTHLY -->
    <div class="card">
        <div class="card-header bg-success text-white">Monthly Sales</div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Month</th>
                    <th>Total</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($monthly)): ?>
                <tr>
                    <td><?php echo $row['month']; ?></td>
                    <td>₱<?php echo $row['total']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>