<?php
include('../includes/db.php');

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// =========================
// ADD TO CART
// =========================
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: cart.php");
    exit();
}

// =========================
// REMOVE ITEM
// =========================
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// =========================
// DISPLAY CART
// =========================
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container {
            width: 650px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
        }
        table { width: 100%; }
        th, td {
            padding: 10px;
            text-align: center;
        }
        .total { font-weight: bold; }
        a { text-decoration: none; }
        .btn {
            padding: 5px 10px;
            background: red;
            color: white;
        }
        .checkout {
            background: green;
            padding: 10px;
            color: white;
            display: inline-block;
            margin-top: 10px;
        }
        .old-price {
            text-decoration: line-through;
            color: gray;
            font-size: 12px;
        }
        .new-price {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Your Cart</h2>

    <a href="../index.php">← Continue Shopping</a>

    <table border="1">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>

        <?php if (!empty($_SESSION['cart'])): ?>

            <?php foreach ($_SESSION['cart'] as $id => $qty): ?>

                <?php
                // Get product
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

                $subtotal = $final_price * $qty;
                $total += $subtotal;
                ?>

                <tr>
                    <td><?php echo $product['name']; ?></td>

                    <td>
                        <?php if ($final_price < $price): ?>
                            <span class="old-price">₱<?php echo $price; ?></span><br>
                            <span class="new-price">₱<?php echo $final_price; ?></span>
                        <?php else: ?>
                            ₱<?php echo $price; ?>
                        <?php endif; ?>
                    </td>

                    <td><?php echo $qty; ?></td>

                    <td>₱<?php echo $subtotal; ?></td>

                    <td>
                        <a class="btn" href="cart.php?remove=<?php echo $id; ?>">Remove</a>
                    </td>
                </tr>

            <?php endforeach; ?>

            <tr>
                <td colspan="3" class="total">Total</td>
                <td colspan="2">₱<?php echo $total; ?></td>
            </tr>

        <?php else: ?>
            <tr>
                <td colspan="5">Cart is empty</td>
            </tr>
        <?php endif; ?>

    </table>

    <?php if (!empty($_SESSION['cart'])): ?>
        <a class="checkout" href="checkout.php">Proceed to Checkout</a>
    <?php endif; ?>

</div>

</body>
</html>