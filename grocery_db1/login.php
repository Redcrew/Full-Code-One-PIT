<?php
include('includes/db.php');

// Variables
$email = "";
$error = "";

// Check if form submitted
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {

        $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $row['password'])) {

                // SESSION
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['role'] = $row['role'];

                // LOG
                include('includes/log.php');
                add_log($conn, $row['id'], "User logged in");

                // ROLE REDIRECT
                if ($row['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                } elseif ($row['role'] == 'cashier') {
                    header("Location: cashier/dashboard.php");
                } elseif ($row['role'] == 'supplier') {
                    header("Location: supplier/dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();

            } else {
                $error = "Incorrect password!";
            }

        } else {
            $error = "User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #4facfe, #00f2fe);
            font-family: Arial;
        }
        .login-box {
            max-width: 400px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="login-box">

    <h3 class="text-center mb-3">🔐 Login</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <input type="email" name="email" class="form-control" 
                   placeholder="Email" value="<?php echo $email; ?>" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" 
                   placeholder="Password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">
            Login
        </button>

    </form>

    <p class="mt-3 text-center">
        No account? <a href="register.php">Register</a>
    </p>

</div>

</body>
</html>