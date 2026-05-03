<?php
include('includes/db.php');

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Allow ONLY customer
if ($_SESSION['role'] != 'customer') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get orders
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center">
        <h2>🧾 My Orders</h2>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>

    <!-- ✅ NO ORDERS -->
    <?php if (mysqli_num_rows($orders) == 0): ?>
        <div class="alert alert-info mt-3">
            No orders yet.
        </div>
    <?php endif; ?>

    <!-- ✅ ORDERS LOOP -->
    <?php while ($order = mysqli_fetch_assoc($orders)): ?>

        <div class="card mt-3 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between">
                    <div>
                        <p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
                        <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
                    </div>

                    <div class="text-end">
                        <p><strong>Total:</strong> ₱<?php echo number_format($order['total_price'], 2); ?></p>

                        <!-- ✅ STATUS -->
                        <?php if ($order['status'] == 'pending'): ?>
                            <span class="badge bg-warning text-dark">🟡 Pending</span>

                        <?php elseif ($order['status'] == 'completed'): ?>
                            <span class="badge bg-success">🟢 Completed</span>

                        <?php elseif ($order['status'] == 'delivered'): ?>
                            <span class="badge bg-primary">🚚 Delivered</span>

                        <?php else: ?>
                            <span class="badge bg-secondary">
                                <?php echo $order['status']; ?>
                            </span>
                        <?php endif; ?>

                        <!-- ✅ RETURN BUTTON -->
                        <?php if ($order['status'] == 'completed'): ?>
                            <div class="mt-2">
                                <a href="return.php?order_id=<?php echo $order['id']; ?>" 
                                   class="btn btn-warning btn-sm">
                                   🔄 Request Return
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <hr>

                <h5>Items:</h5>

                <?php
                $stmt2 = mysqli_prepare($conn, "
                    SELECT p.name, oi.quantity, oi.subtotal
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?
                ");
                mysqli_stmt_bind_param($stmt2, "i", $order['id']);
                mysqli_stmt_execute($stmt2);
                $items = mysqli_stmt_get_result($stmt2);
                ?>

                <ul class="list-group">
                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>
                                <?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)
                            </span>
                            <span>
                                ₱<?php echo number_format($item['subtotal'], 2); ?>
                            </span>
                        </li>
                    <?php endwhile; ?>
                </ul>

            </div>
        </div>

    <?php endwhile; ?>

</div>

</body>
</html>