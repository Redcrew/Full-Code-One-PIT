<?php
include('../includes/db.php');

// Check admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get product ID
if (!isset($_GET['id'])) {
    header("Location: add-product.php");
    exit();
}

$id = $_GET['id'];

// Fetch product
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

$name = $product['name'];
$price = $product['price'];
$stock = $product['stock'];
$image = $product['image'];
$description = $product['description'];

$success = "";
$error = "";

// Update product
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];
    $description = $_POST['description'];

    $stmt = mysqli_prepare($conn, "UPDATE products SET name=?, price=?, stock=?, image=?, description=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sdissi", $name, $price, $stock, $image, $description, $id);

    if (mysqli_stmt_execute($stmt)) {
        $success = "Product updated!";
    } else {
        $error = "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
        }
        input, textarea {
            width: 100%;
            margin: 8px 0;
            padding: 8px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: blue;
            color: white;
            border: none;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Product</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <input type="text" name="name" value="<?php echo $name; ?>">
        <input type="number" step="0.01" name="price" value="<?php echo $price; ?>">
        <input type="number" name="stock" value="<?php echo $stock; ?>">
        <input type="text" name="image" value="<?php echo $image; ?>">
        <textarea name="description"><?php echo $description; ?></textarea>

        <button type="submit" name="update">Update Product</button>
    </form>
</div>

</body>
</html>