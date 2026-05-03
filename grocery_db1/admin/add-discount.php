<?php
include('../includes/db.php');

// Restrict to admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// ADD DISCOUNT
if (isset($_POST['add'])) {
    $product_id = $_POST['product_id'];
    $percent = $_POST['percent'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    $stmt = mysqli_prepare($conn, "
        INSERT INTO discounts (product_id, discount_percent, start_date, end_date)
        VALUES (?, ?, ?, ?)
    ");
    mysqli_stmt_bind_param($stmt, "iiss", $product_id, $percent, $start, $end);
    mysqli_stmt_execute($stmt);

    $success = "Discount added successfully!";
}

// FETCH PRODUCTS
$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Discount</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
        <h3 class="text-center mb-4">💸 Add Discount</h3>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Product</label>
                <select name="product_id" class="form-select" required>
                    <?php while ($p = mysqli_fetch_assoc($products)): ?>
                        <option value="<?php echo $p['id']; ?>">
                            <?php echo $p['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount (%)</label>
                <input type="number" name="percent" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" required>
            </div>

            <button type="submit" name="add" class="btn btn-success w-100">
                Add Discount
            </button>

        </form>

        <a href="../index.php" class="btn btn-secondary mt-3 w-100">
            ← Back to Store
        </a>
    </div>

</div>

</body>
</html>