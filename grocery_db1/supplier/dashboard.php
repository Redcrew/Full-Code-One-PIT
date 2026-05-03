<?php
include('../includes/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'supplier') {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Supplier Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>🚚 Supplier Dashboard</h2>

<a href="restock.php" class="btn btn-success">Restock Products</a>
<a href="../index.php" class="btn btn-secondary">Store</a>
<a href="../logout.php" class="btn btn-danger">Logout</a>

</body>
</html>