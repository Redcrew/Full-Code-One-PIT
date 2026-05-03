<?php
include('../includes/db.php');
include('../includes/log.php');

add_log($conn, $_SESSION['user_id'], "Placed an order");

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Cart is empty!";
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;

// =========================
// CALCULATE TOTAL (WITH DISCOUNT)
// =========================
foreach ($_SESSION['cart'] as $id => $qty) {

    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    $price = $product['price'];
    $final_price = $price;

    // 🔥 CHECK DISCOUNT
    $discount_query = mysqli_query($conn, "
        SELECT * FROM discounts 
        WHERE product_id = $id
    ");

    if (mysqli_num_rows($discount_query) > 0) {
        $discount = mysqli_fetch_assoc($discount_query);
        $percent = $discount['discount_percent'];

        $final_price = $price - ($price * $percent / 100);
    }

    $total += $final_price * $qty;
}

// =========================
// SAVE ORDER
// =========================
if (isset($_POST['checkout'])) {

    // Insert into orders
    $stmt = mysqli_prepare($conn, "
        INSERT INTO orders (user_id, total_price) 
        VALUES (?, ?)
    ");
    mysqli_stmt_bind_param($stmt, "id", $user_id, $total);
    mysqli_stmt_execute($stmt);

    $order_id = mysqli_insert_id($conn);

    // Insert items
    foreach ($_SESSION['cart'] as $id => $qty) {

        $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $product = mysqli_fetch_assoc($result);

        $price = $product['price'];
        $final_price = $price;

        // 🔥 CHECK DISCOUNT AGAIN
        $discount_query = mysqli_query($conn, "
            SELECT * FROM discounts 
            WHERE product_id = $id
        ");

        if (mysqli_num_rows($discount_query) > 0) {
            $discount = mysqli_fetch_assoc($discount_query);
            $percent = $discount['discount_percent'];

            $final_price = $price - ($price * $percent / 100);
        }

        $subtotal = $final_price * $qty;

        $stmt = mysqli_prepare($conn, "
            INSERT INTO order_items (order_id, product_id, quantity, subtotal)
            VALUES (?, ?, ?, ?)
        ");
        mysqli_stmt_bind_param($stmt, "iiid", $order_id, $id, $qty, $subtotal);
        mysqli_stmt_execute($stmt);

        // 🔥 UPDATE STOCK
        mysqli_query($conn, "
            UPDATE products 
            SET stock = stock - $qty 
            WHERE id = $id
        ");
    }

    // Clear cart
    unset($_SESSION['cart']);

    ?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }
        .box {
            width: 400px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .success {
            color: green;
            font-size: 22px;
            margin-bottom: 10px;
        }
        .btn {
            display: block;
            margin-top: 10px;
            padding: 10px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
        }
        .home { background: green; }
        .orders { background: blue; }
    </style>
</head>
<body>

<div class="box">
    <div class="success">✅ Order Placed Successfully!</div>

    <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
    <p><strong>Total Paid:</strong> ₱<?php echo $total; ?></p>

    <a class="btn home" href="../index.php">Back to Store</a>
    <a class="btn orders" href="../orders.php">View My Orders</a>
</div>

</body>
</html>
<?php
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            text-align: center;
        }
        .btn {
            background: green;
            color: white;
            padding: 10px;
            border: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Checkout</h2>

    <p><strong>Total Amount:</strong> ₱<?php echo $total; ?></p>

    <form method="POST">
        <button class="btn" type="submit" name="checkout">Confirm Order</button>
    </form>

    <br>
    <a href="cart.php">← Back to Cart</a>
</div>

</body>
</html>