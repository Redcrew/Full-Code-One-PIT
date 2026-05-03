<?php
include('../includes/db.php');

// admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// GET LOGS
$logs = mysqli_query($conn, "
    SELECT l.*, u.name 
    FROM logs l
    JOIN users u ON l.user_id = u.id
    ORDER BY l.log_time DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Audit Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>📝 Audit Logs</h2>
    <a href="../index.php" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered">
        <tr>
            <th>User</th>
            <th>Action</th>
            <th>Date</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($logs)): ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['action']; ?></td>
            <td><?php echo $row['log_time']; ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>