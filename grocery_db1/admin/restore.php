<?php
include('../includes/db.php');

// admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$message = "";

// RESTORE FUNCTION
if (isset($_POST['restore'])) {

    $file = $_POST['file']; // selected file
    $path = "../backups/" . $file;

    if (file_exists($path)) {

        $sql = file_get_contents($path);
        $queries = explode(";", $sql);

        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                mysqli_query($conn, $query);
            }
        }

        $message = "✅ Database restored successfully!";

        // log
        include('../includes/log.php');
        add_log($conn, $_SESSION['user_id'], "Restored database using $file");

    } else {
        $message = "❌ Backup file not found!";
    }
}

// GET FILES
$files = [];
$backup_dir = "../backups/";

if (is_dir($backup_dir)) {
    $files = scandir($backup_dir);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restore System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f5f5f5;">

<div class="container mt-4">

    <div class="d-flex justify-content-between">
        <h2>♻️ Restore Database</h2>
        <a href="../index.php" class="btn btn-secondary">Back</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info mt-3"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="card mt-3">
        <div class="card-body">

            <form method="POST">

                <label>Select Backup File:</label>
                <select name="file" class="form-control mb-3">

                    <?php foreach ($files as $file): ?>
                        <?php if ($file != "." && $file != ".."): ?>
                            <option value="<?php echo $file; ?>">
                                <?php echo $file; ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>

                </select>

                <button name="restore" class="btn btn-success">
                    Restore Database
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>