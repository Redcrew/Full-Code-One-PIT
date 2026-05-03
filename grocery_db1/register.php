<?php
include('includes/db.php');

$name = "";
$email = "";
$password = "";
$role = "customer"; // default
$error = "";
$success = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Basic validation
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = "All fields are required!";
    } else {

        // Check email
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "Email already registered!";
        } else {

            // Insert user with role
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $role);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Registration successful!";
                $name = $email = $password = "";
                $role = "customer";
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container {
            width: 300px;
            margin: 80px auto;
            background: #fff;
            padding: 20px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
        }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" value="<?php echo $name; ?>">
        <input type="email" name="email" placeholder="Email" value="<?php echo $email; ?>">
        <input type="password" name="password" placeholder="Password">

        <!-- ROLE DROPDOWN -->
        <select name="role">
            <option value="customer" <?php if($role=='customer') echo 'selected'; ?>>Customer</option>
            <option value="cashier" <?php if($role=='cashier') echo 'selected'; ?>>Cashier</option>
            <option value="supplier" <?php if($role=='supplier') echo 'selected'; ?>>Supplier</option>
        </select>

        <button type="submit" name="register">Register</button>
    </form>

    <p><a href="login.php">Login</a></p>
</div>

</body>
</html>