<?php
include('../includes/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'cashier') {
    header("Location: ../index.php");
    exit();
}

// update status
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "UPDATE orders SET status='completed' WHERE id=$id");
}

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>📦 Orders</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Total</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($o = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?php echo $o['id']; ?></td>
    <td>₱<?php echo $o['total_price']; ?></td>
    <td><?php echo $o['status']; ?></td>
    <td>
        <?php if ($o['status'] == 'pending'): ?>
            <a href="?id=<?php echo $o['id']; ?>" class="btn btn-success btn-sm">
                Complete
            </a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>