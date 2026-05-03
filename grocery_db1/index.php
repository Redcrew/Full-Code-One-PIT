<?php
include('includes/db.php');

// Fetch products
$query = "SELECT * FROM products WHERE 1";

// SEARCH
if (!empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $query .= " AND name LIKE ?";
}

// PRICE FILTER
if (!empty($_GET['min_price'])) {
    $query .= " AND price >= ?";
}

if (!empty($_GET['max_price'])) {
    $query .= " AND price <= ?";
}

// PREPARE
$stmt = mysqli_prepare($conn, $query);

// PARAMETERS
$params = [];
$types = "";

// SEARCH
if (!empty($_GET['search'])) {
    $params[] = $search;
    $types .= "s";
}

// MIN PRICE
if (!empty($_GET['min_price'])) {
    $params[] = $_GET['min_price'];
    $types .= "d";
}

// MAX PRICE
if (!empty($_GET['max_price'])) {
    $params[] = $_GET['max_price'];
    $types .= "d";
}

// Bind if needed
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grocery Store</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }

        .header {
            background: green;
            color: white;
            padding: 10px;
            text-align: center;
        }

        .container {
            width: 90%;
            margin: 20px auto;
        }

        .product {
            width: 200px;
            background: white;
            padding: 10px;
            margin: 10px;
            display: inline-block;
            border-radius: 5px;
            text-align: center;
        }

        img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .price { color: green; font-weight: bold; }
        .stock { font-size: 12px; color: gray; }

        .top-bar {
            text-align: right;
            margin-bottom: 10px;
        }

        a {
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Local Grocery Store</h2>
</div>

<div class="container">

<div class="top-bar">
<?php if (isset($_SESSION['user_id'])): ?>

Welcome, <?php echo $_SESSION['user_name']; ?> |

<!-- CUSTOMER -->
<?php if ($_SESSION['role'] == 'customer'): ?>
    <a href="cart/cart.php">Cart</a>
    <a href="orders.php">My Orders</a>
    <a href="return.php">Return Request</a>
<?php endif; ?>

<!-- ADMIN -->
<?php if ($_SESSION['role'] == 'admin'): ?>
    <a href="admin/dashboard.php">Dashboard</a>
    <a href="admin/add-product.php">Add Product</a>
    <a href="admin/manage-orders.php">Manage Orders</a>
    <a href="admin/add-discount.php">Add Discount</a>
    <a href="admin/suppliers.php">Suppliers</a>
    <a href="admin/purchase.php">Restock</a>
    <a href="admin/backup.php" class="btn btn-primary">💾 Backup</a>
    <a href="admin/restore.php" class="btn btn-success">♻️ Restore</a>
    <a href="admin/logs.php" class="btn btn-dark">📝 Logs</a>
    <a href="admin/manage-returns.php">Returns</a>
<?php endif; ?>

<!-- CASHIER -->
<?php if ($_SESSION['role'] == 'cashier'): ?>
    <a href="admin/manage-orders.php">Process Orders</a>
<?php endif; ?>

<!-- SUPPLIER -->
<?php if ($_SESSION['role'] == 'supplier'): ?>
    <a href="admin/add-product.php">Manage Products</a>
<?php endif; ?>

<a href="logout.php">Logout</a>

<?php else: ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php endif; ?>
</div>

<!-- SEARCH -->
<form method="GET">
    <input type="text" name="search" placeholder="Search product..." 
           value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">

    <input type="number" name="min_price" placeholder="Min Price">
    <input type="number" name="max_price" placeholder="Max Price">

    <button type="submit">Search</button>
</form>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
<div class="product">

    <img src="uploads/<?php echo $row['image']; ?>" alt="product">

    <h4><?php echo $row['name']; ?></h4>

    <?php
    $price = $row['price'];
    $final_price = $price;

    $product_id = $row['id'];

    // 🔥 DISCOUNT CHECK (NO DATE FOR NOW)
    $discount_query = mysqli_query($conn, "
        SELECT * FROM discounts 
        WHERE product_id = $product_id
    ");

    if (mysqli_num_rows($discount_query) > 0) {
        $discount = mysqli_fetch_assoc($discount_query);
        $percent = $discount['discount_percent'];

        $final_price = $price - ($price * $percent / 100);
    }
    ?>

    <!-- SALE LABEL -->
    <?php if ($final_price < $price): ?>
        <p style="color:red; font-size:12px;">🔥 SALE</p>
    <?php endif; ?>

    <!-- PRICE DISPLAY -->
    <?php if ($final_price < $price): ?>
        <p class="price">
            <span style="text-decoration: line-through; color: gray;">
                ₱<?php echo $price; ?>
            </span><br>
            <span style="color:red; font-weight:bold;">
                ₱<?php echo $final_price; ?>
            </span>
        </p>
    <?php else: ?>
        <p class="price">₱<?php echo $price; ?></p>
    <?php endif; ?>

    <p class="stock">Stock: <?php echo $row['stock']; ?></p>

    <form method="POST" action="cart/cart.php">
        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
        <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>

</div>
<?php endwhile; ?>

</div>
<?php if (isset($_SESSION['role'])): ?>

    <?php if ($_SESSION['role'] == 'admin'): ?>
        <a href="admin/dashboard.php" class="btn btn-secondary">← Dashboard</a>

    <?php elseif ($_SESSION['role'] == 'cashier'): ?>
        <a href="cashier/dashboard.php" class="btn btn-secondary">← Dashboard</a>

    <?php elseif ($_SESSION['role'] == 'supplier'): ?>
        <a href="supplier/dashboard.php" class="btn btn-secondary">← Dashboard</a>

    <?php endif; ?>

<?php endif; ?>
</body>
</html>