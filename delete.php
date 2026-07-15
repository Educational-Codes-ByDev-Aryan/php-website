<?php
// include('connection.php');
include("process\connection.php");

$id = $_GET['id'];
// print_r($id);exit;

$query = "Delete from applyform where id='$id'";
$result = mysqli_query($conn, $query);

mysqli_close($conn);
header("location: view.php");

?>