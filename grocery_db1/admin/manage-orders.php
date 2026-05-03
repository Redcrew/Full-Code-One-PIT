<?php
include('../includes/db.php');
// Allow admin + cashier
if (!isset($_SESSION['role']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'cashier')) {

    header("Location: ../index.php"); // ✅ NOT login
    exit();
}

// Get all orders
$result = mysqli_query($conn, "
    SELECT o.*, u.name 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.order_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container {
            width: 800px;
            margin: 30px auto;
            background: white;
            padding: 20px;
        }
        .order {
            border: 1px solid #ccc;
            margin-bottom: 15px;
            padding: 10px;
        }
        .item {
            margin-left: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>All Orders</h2>
    <a href="../index.php">← Back to Store</a>

    <?php while ($order = mysqli_fetch_assoc($result)): ?>
        <div class="order">
            <p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
            <p><strong>Customer:</strong> <?php echo $order['name']; ?></p>
            <p><strong>Total:</strong> ₱<?php echo $order['total_price']; ?></p>
            <?php if ($order['status'] == 'pending'): ?>
    <a href="update-status.php?id=<?php echo $order['id']; ?>&status=completed">
        Mark as Completed
    </a>
<?php endif; ?>
            <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>

            <h4>Items:</h4>

            <?php
            $stmt = mysqli_prepare($conn, "
                SELECT p.name, oi.quantity, oi.subtotal
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?
            ");
            mysqli_stmt_bind_param($stmt, "i", $order['id']);
            mysqli_stmt_execute($stmt);
            $items = mysqli_stmt_get_result($stmt);
            ?>

            <?php while ($item = mysqli_fetch_assoc($items)): ?>
                <div class="item">
                    <?php echo $item['name']; ?> 
                    (x<?php echo $item['quantity']; ?>) 
                    - ₱<?php echo $item['subtotal']; ?>
                </div>
            <?php endwhile; ?>

        </div>
    <?php endwhile; ?>

</div>

</body>
</html>