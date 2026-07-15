<?php
session_start();
if (!isset($_SESSION["login_id"])) {
    header("Location: ../login.php");
    exit();
}

require dirname(__DIR__) . "/process/connection.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query = "DELETE FROM user WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: view_users.php");
        exit();
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
