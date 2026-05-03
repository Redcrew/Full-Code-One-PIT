<?php
include('includes/db.php');

// check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// GET USER ORDERS (IMPORTANT)
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

// SUBMIT RETURN
if (isset($_POST['submit'])) {
    $order_id = $_POST['order_id'];
    $reason = $_POST['reason'];

    $stmt2 = mysqli_prepare($conn, "INSERT INTO returns (order_id, reason) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt2, "is", $order_id, $reason);
    mysqli_stmt_execute($stmt2);

    echo "<script>alert('Return request submitted!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Request</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f5f5f5;">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center">
        <h2>🔄 Request Return</h2>
        <a href="orders.php" class="btn btn-secondary">Back</a>
    </div>

    <div class="card mt-3 shadow-sm">
        <div class="card-header bg-primary text-white">
            Submit Return Request
        </div>
        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Select Order</label>
                    <select name="order_id" class="form-control">
                        <?php while ($o = mysqli_fetch_assoc($orders)): ?>
                            <option value="<?php echo $o['id']; ?>">
                                Order #<?php echo $o['id']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Reason</label>
                    <textarea name="reason" class="form-control" placeholder="Enter reason..." required></textarea>
                </div>

                <button class="btn btn-success" name="submit">
                    Submit Request
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>