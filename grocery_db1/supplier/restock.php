<?php
include('../includes/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'supplier') {
    header("Location: ../index.php");
    exit();
}

// restock
if (isset($_POST['restock'])) {
    $id = $_POST['product_id'];
    $qty = $_POST['quantity'];

    mysqli_query($conn, "UPDATE products SET stock = stock + $qty WHERE id = $id");
}

$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>📦 Restock Products</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<form method="POST">

<select name="product_id" class="form-control mb-2">
<?php while ($p = mysqli_fetch_assoc($products)): ?>
    <option value="<?php echo $p['id']; ?>">
        <?php echo $p['name']; ?> (Stock: <?php echo $p['stock']; ?>)
    </option>
<?php endwhile; ?>
</select>

<input type="number" name="quantity" class="form-control mb-2" placeholder="Quantity" required>

<button name="restock" class="btn btn-success">Add Stock</button>

</form>

</body>
</html>