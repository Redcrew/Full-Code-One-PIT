<?php
function add_log($conn, $user_id, $action) {
    $stmt = mysqli_prepare($conn, "INSERT INTO logs (user_id, action) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "is", $user_id, $action);
    mysqli_stmt_execute($stmt);
}
?>