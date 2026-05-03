<?php
include('../includes/db.php');
include('../includes/log.php');

add_log($conn, $_SESSION['user_id'], "Restocked product ID $product_id (Qty: $quantity)");

// Allow admin + supplier
if (!isset($_SESSION['role']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'supplier')) {
    header("Location: ../index.php");
    exit();
}

// ADD PURCHASE (RESTOCK)
if (isset($_POST['add'])) {

    $supplier_id = $_POST['supplier_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if ($quantity > 0) {

        // Save purchase
        $stmt = mysqli_prepare($conn, "INSERT INTO purchases (supplier_id, product_id, quantity) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iii", $supplier_id, $product_id, $quantity);
        mysqli_stmt_execute($stmt);

        // UPDATE STOCK
        mysqli_query($conn, "UPDATE products SET stock = stock + $quantity WHERE id = $product_id");
    }
}

// GET suppliers
$suppliers = mysqli_query($conn, "SELECT * FROM suppliers");

// GET products
$products = mysqli_query($conn, "SELECT * FROM products");

// GET purchase history
$history = mysqli_query($conn, "
    SELECT p.*, s.name AS supplier_name, pr.name AS product_name
    FROM purchases p
    JOIN suppliers s ON p.supplier_id = s.id
    JOIN products pr ON p.product_id = pr.id
    ORDER BY p.purchase_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restock Products</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📦 Restock Products</h2>
        <a href="../index.php" class="btn btn-secondary">Back</a>
    </div>

    <!-- FORM -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Add Stock
        </div>
        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <?php 
                        mysqli_data_seek($suppliers, 0);
                        while ($s = mysqli_fetch_assoc($suppliers)): ?>
                            <option value="<?php echo $s['id']; ?>">
                                <?php echo $s['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Product</label>
                    <select name="product_id" class="form-control">
                        <?php 
                        mysqli_data_seek($products, 0);
                        while ($p = mysqli_fetch_assoc($products)): ?>
                            <option value="<?php echo $p['id']; ?>">
                                <?php echo $p['name']; ?> (Stock: <?php echo $p['stock']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" required>
                </div>

                <button type="submit" name="add" class="btn btn-success">
                    Restock
                </button>

            </form>

        </div>
    </div>

    <!-- HISTORY -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            Purchase History
        </div>
        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($history)): ?>
                        <tr>
                            <td><?php echo $row['supplier_name']; ?></td>
                            <td><?php echo $row['product_name']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><?php echo $row['purchase_date']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>