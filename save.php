<?php
// include_once('connection.php');
include("process\connection.php");
// require dirname(__DIR__) . "\process\connection.php";


if(isset($_FILES['img']))
{
    $errors = array();

    $file_name = $_FILES['img']['name'];
    $file_type = $_FILES['img']['type'];
    $file_size = $_FILES['img']['size'] / 1024;
    $file_tmp = $_FILES['img']['tmp_name'];
    
    $file_ext = end(explode('.', $file_name));
    $extension = array("jpeg", "jpg", "png");

    // echo "<pre>";
    // echo $file_name."<br>".$file_type."<br>".$file_size."<br>".$file_tmp."<br>".$file_ext."<br>";

    //Validation to the image
    if(in_array($file_ext, $extension) == false)
    {
        $errors[] = "This file extension not allow...";
    }

    if($file_size > 2097152) // 2MB
    {
        $errors[] = "File size must be 2mb or lower";
    }

    if(empty($errors) == true)
    {
        move_uploaded_file($file_tmp, "images/" . $file_name);
    }
    else
    {
        print_r($errors);
        die();
    }
}


if(isset($_POST['submit'])){
    // echo "hii";exit;
    $fullname = $_POST['fullname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $idProof = $_POST['idProof'];
    $education = $_POST['education'];
    $medical = $_POST['medical'];
    $img = $file_name;

    
    $query = "INSERT INTO applyform (fullname,dob,gender,address,contact,email,idproof,education,medical,img) VALUES ('{$fullname}', '{$dob}', '{$gender}', '{$address}', '{$contact}','{$email}','{$idProof}','{$education}','{$medical}','{$img}')";
    // print_r($query);
    $result = mysqli_query($conn, $query);
    mysqli_close($conn);
    header("location:view.php");
}
?>