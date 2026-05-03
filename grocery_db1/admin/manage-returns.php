<?php
include('../includes/db.php');

// admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// UPDATE STATUS
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // GET return info
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM returns WHERE id=" . intval($id)));

// UPDATE status
mysqli_query($conn, "UPDATE returns SET status='$status' WHERE id=" . intval($id));

// ✅ IF APPROVED → RESTOCK
if ($status == 'approved') {

    // get order items
    $items = mysqli_query($conn, "
        SELECT product_id, quantity 
        FROM order_items 
        WHERE order_id = {$r['order_id']}
    ");

    while ($item = mysqli_fetch_assoc($items)) {

        // add stock back
        mysqli_query($conn, "
            UPDATE products 
            SET stock = stock + {$item['quantity']} 
            WHERE id = {$item['product_id']}
        ");
    }
}
}

// ✅ THIS WAS MISSING
$returns = mysqli_query($conn, "
    SELECT r.*, o.id AS order_id 
    FROM returns r
    JOIN orders o ON r.order_id = o.id
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Returns</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f5f5f5;">

<div class="container mt-4">

    <div class="d-flex justify-content-between">
        <h2>🔄 Return Requests</h2>
        <a href="../index.php" class="btn btn-secondary">Back</a>
    </div>

    <div class="card mt-3 shadow-sm">
        <div class="card-body">

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Order</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($r = mysqli_fetch_assoc($returns)): ?>
                    <tr>
                        <td>#<?php echo $r['order_id']; ?></td>
                        <td><?php echo $r['reason']; ?></td>

                        <td>
                            <?php if ($r['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif ($r['status'] == 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rejected</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($r['status'] == 'pending'): ?>
                                <a href="?id=<?php echo $r['id']; ?>&status=approved" 
                                   class="btn btn-success btn-sm">Approve</a>

                                <a href="?id=<?php echo $r['id']; ?>&status=rejected" 
                                   class="btn btn-danger btn-sm">Reject</a>
                            <?php else: ?>
                                <span class="text-muted">No action</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>