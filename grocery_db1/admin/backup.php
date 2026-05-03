<?php
include('../includes/db.php');

// admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$message = "";

// CREATE BACKUP
if (isset($_POST['backup'])) {

    $mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";
    $database = "grocery_db1";

    // create folder if not exists
    if (!is_dir("../backups")) {
        mkdir("../backups");
    }

    $filename = "backup_" . date("Y-m-d_H-i-s") . ".sql";
    $backup_path = "../backups/" . $filename;

    $command = "\"$mysqldump\" -u root $database > \"$backup_path\"";

    exec($command, $output, $result);

    if ($result === 0) {
        $message = "✅ Backup created successfully!";

        // log
        include('../includes/log.php');
        add_log($conn, $_SESSION['user_id'], "Created database backup");
    } else {
        $message = "❌ Backup failed!";
    }
}

// GET BACKUP FILES
$files = [];
$backup_dir = "../backups/";

if (is_dir($backup_dir)) {
    $files = scandir($backup_dir);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Backup System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f5f5f5;">

<div class="container mt-4">

    <div class="d-flex justify-content-between">
        <h2>💾 Database Backup</h2>
        <a href="../index.php" class="btn btn-secondary">Back</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info mt-3"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- CREATE BACKUP -->
    <div class="card mt-3">
        <div class="card-body">
            <form method="POST">
                <button name="backup" class="btn btn-primary">
                    Create Backup
                </button>
            </form>
        </div>
    </div>

    <!-- FILE LIST -->
    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            Available Backups
        </div>
        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th>File Name</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($files as $file): ?>
                    <?php if ($file != "." && $file != ".."): ?>
                        <tr>
                            <td><?php echo $file; ?></td>
                            <td>
                                <a href="../backups/<?php echo $file; ?>" 
                                   class="btn btn-success btn-sm" download>
                                    Download
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>

            </table>

        </div>
    </div>

</div>

</body>
</html>