<?php
include('../includes/db.php');

// Restrict access (admin only)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// ADD SUPPLIER
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $address = trim($_POST['address']);

    if (!empty($name)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO suppliers (name, contact, address) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $contact, $address);
        mysqli_stmt_execute($stmt);
    }
}

// GET SUPPLIERS
$result = mysqli_query($conn, "SELECT * FROM suppliers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Suppliers</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container {
            width: 700px;
            margin: 30px auto;
            background: white;
            padding: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }
        button {
            padding: 8px 15px;
            background: green;
            color: white;
            border: none;
        }
        .supplier {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Supplier Management</h2>
    <a href="../index.php">← Back</a>

    <h3>Add Supplier</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Supplier Name" required>
        <input type="text" name="contact" placeholder="Contact">
        <textarea name="address" placeholder="Address"></textarea>
        <button type="submit" name="add">Add Supplier</button>
    </form>

    <h3>Supplier List</h3>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="supplier">
            <strong><?php echo $row['name']; ?></strong><br>
            Contact: <?php echo $row['contact']; ?><br>
            Address: <?php echo $row['address']; ?>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>