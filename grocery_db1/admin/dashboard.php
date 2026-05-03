<?php
include('../includes/db.php');

// Restrict admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// TOTAL USERS
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$total_users = mysqli_fetch_assoc($result)['total'];

// TOTAL PRODUCTS
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$total_products = mysqli_fetch_assoc($result)['total'];

// TOTAL ORDERS
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
$total_orders = mysqli_fetch_assoc($result)['total'];

// TOTAL SALES
$result = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders");
$total_sales = mysqli_fetch_assoc($result)['total'] ?? 0;

// TODAY SALES
$result = mysqli_query($conn, "
    SELECT SUM(total_price) as today 
    FROM orders 
    WHERE DATE(order_date) = CURDATE()
");
$today_sales = mysqli_fetch_assoc($result)['today'] ?? 0;

// LOW STOCK
$low_stock = mysqli_query($conn, "SELECT * FROM products WHERE stock <= 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f5f5f5;">

<div class="container mt-4">

    <h2>📊 Admin Dashboard</h2>
    <a href="../index.php" class="btn btn-secondary mb-3">← Back to Store</a>


    <div class="row">

        <!-- USERS -->
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow-lg mb-3">
                <div class="card-body">
                    <h5>👤 Users</h5>
                    <h2><?php echo $total_users; ?></h2>
                </div>
            </div>
        </div>

        <!-- PRODUCTS -->
        <div class="col-md-3">
            <div class="card text-white bg-success shadow-lg mb-3">
                <div class="card-body">
                    <h5>📦 Products</h5>
                    <h2><?php echo $total_products; ?></h2>
                </div>
            </div>
        </div>

        <!-- ORDERS -->
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow-lg mb-3">
                <div class="card-body">
                    <h5>🧾 Orders</h5>
                    <h2><?php echo $total_orders; ?></h2>
                </div>
            </div>
        </div>

        <!-- SALES -->
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow-lg mb-3">
                <div class="card-body">
                    <h5>💰 Total Sales</h5>
                    <h2>₱<?php echo number_format($total_sales, 2); ?></h2>
                </div>
            </div>
        </div>

        <!-- TODAY SALES -->
        <div class="col-md-3">
            <div class="card text-white bg-dark shadow-lg mb-3">
                <div class="card-body">
                    <h5>📅 Today's Sales</h5>
                    <h2>₱<?php echo number_format($today_sales, 2); ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- LOW STOCK -->
    <div class="card mt-4">
        <div class="card-header bg-danger text-white">
            ⚠ Low Stock Products
        </div>
        <div class="card-body">

            <?php if (mysqli_num_rows($low_stock) > 0): ?>
                <?php while ($p = mysqli_fetch_assoc($low_stock)): ?>
                    <p>
                        <?php echo $p['name']; ?> 
                        (Stock: <?php echo $p['stock']; ?>)
                    </p>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No low stock items</p>
            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>