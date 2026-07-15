<?php
session_start();
if (!isset($_SESSION["login_id"])) {
    header("Location: ../login.php");
    exit();
}

require dirname(__DIR__) . "/process/connection.php";

if (!isset($_GET['id'])) {
    header("Location: view_users.php");
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM user WHERE id = $id");

if (!$result || mysqli_num_rows($result) !== 1) {
    echo "User not found.";
    exit();
}

$user = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $role_id = $_POST['role_id'];

    $updateQuery = "UPDATE user SET fullname='$fullname', email='$email', username='$username', role_id='$role_id' WHERE id=$id";

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: view_users.php");
        exit();
    } else {
        echo "Error updating user: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="../assets_new/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit User</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Role ID</label>
            <input type="number" name="role_id" class="form-control" value="<?= $user['role_id'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update User</button>
        <a href="view_users.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
