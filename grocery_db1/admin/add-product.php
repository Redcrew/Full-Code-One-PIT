<?php
include('../includes/db.php');

// 🔒 Restrict access (admin + supplier only)
if (!isset($_SESSION['role']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'supplier')) {
    
    header("Location: ../login.php");
    exit();
}

$name = "";
$price = "";
$stock = "";
$image = "";
$description = "";
$success = "";
$error = "";

// Handle form submit
if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    // your insert code here...

    // ✅ LOG AFTER $name EXISTS
    include('../includes/log.php');
    add_log($conn, $_SESSION['user_id'], "Added product: $name");
    // ✅ PUT IMAGE CODE HERE
    $image_name = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if (!empty($image_name)) {
        move_uploaded_file($tmp, "../uploads/" . $image_name);
    }

    if (empty($name) || empty($price) || empty($stock)) {
        $error = "Please fill all required fields!";
    } else {

        $stmt = mysqli_prepare($conn, "INSERT INTO products (name, price, stock, image, description) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sdiss", $name, $price, $stock, $image_name, $description);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Product added successfully!";
            $name = $price = $stock = $image = $description = "";
        } else {
            $error = "Error adding product!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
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
            background: green;
            color: white;
            border: none;
        }
        .success { color: green; }
        .error { color: red; }
        a { display: inline-block; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Product</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" value="<?php echo $name; ?>">
        <input type="number" step="0.01" name="price" placeholder="Price" value="<?php echo $price; ?>">
        <input type="number" name="stock" placeholder="Stock" value="<?php echo $stock; ?>">
        <input type="file" name="image">
        <textarea name="description" placeholder="Description"><?php echo $description; ?></textarea>

        <button type="submit" name="add">Add Product</button>
    </form>
<h3>Product List</h3>

<table border="1" width="100%">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM products");

while ($row = mysqli_fetch_assoc($result)):
?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td>₱<?php echo $row['price']; ?></td>
    <td><?php echo $row['stock']; ?></td>
    <td>
        <a href="edit-product.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete-product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
    <a href="../index.php">← Back to Store</a>
</div>

</body>
</html>