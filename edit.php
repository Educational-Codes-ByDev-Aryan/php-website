<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Data</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7onXzYCSyN4QVgPJMZTzKdvLUuJ/o" crossorigin="anonymous">
    <link rel="stylesheet" href="Applyform.css">
        
</head>

<?php
// include("connection.php");
include("process\connection.php");
error_reporting(0);

$sid = intval($_GET['id']);
$query = "SELECT * FROM applyform WHERE id='$sid'";
$result = mysqli_query($conn, $query) or die('Query Failed...');
$row = mysqli_fetch_assoc($result);
?>

<body>
    <div class="container"><br>
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">

                <form method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="fullName">Full Name:</label>
                        <input class="form-control" type="text" id="fullName" name="fullname"
                            value="<?php echo htmlspecialchars($row['fullname']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth:</label>
                        <input type="date" id="dob" name="dob" value="<?php echo $row['dob']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender:</label>
                        <select id="gender" name="gender" required>
                            <option value="">--Select--</option>
                            <option value="Male" <?php if($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                            <option value="Other" <?php if($row['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="address">Residential Address:</label>
                        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($row['address']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="contact">Contact Number:</label>
                        <input type="tel" id="contact" name="contact" value="<?php echo $row['contact']; ?>" required pattern="[0-9]{10}">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="idProof">ID Proof:</label>
                        <input type="text" id="idProof" name="idProof" value="<?php echo htmlspecialchars($row['idProof']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="education">Education Qualification:</label>
                        <input type="text" id="education" name="education" value="<?php echo htmlspecialchars($row['education']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="medical">Medical Certificate Number:</label>
                        <input type="text" id="medical" name="medical" value="<?php echo htmlspecialchars($row['medical']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Your Photo:</label>
                        <input type="file" name="new-img" class="form-control">
                        <br>
                        <img src="images/<?php echo htmlspecialchars($row['img']);?>" height="50px">
                        <input type="hidden" name="old-image" value="<?php echo htmlspecialchars($row['img']);?>">
                    </div>

                    <center>
                        <input type="submit" name="submit" class="btn btn-success" value="Update">
                        <!-- <a class="btn btn-primary" href="view.php">View</a> -->
                    </center>
                </form>
            </div>
        </div>
    </div>
</body>

</html>

<?php


    if (!empty($_FILES['new-img']['name'])){
        $file_name =$_post['old-image'];
    }else
     {

        $errors = array();
        
        $file_name = $_FILES['new-img']['name'];
        $file_tmp = $_FILES['new-img']['tmp_name'];
        $file_size = $_FILES['new-img']['size'] / 1024;
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $extensions = array("jpeg", "jpg", "png");

        // if (in_array($file_ext, $extensions) == false) {
        //     $errors[] = "this file extension is not allow....";
        // }

        if ($file_size > 2097152) {
            $errors[] = "file size must be 2MB or lower.";
        }

        if (empty($errors)==true) {
            move_uploaded_file($file_tmp, "images/" . $file_name);
        } else {
            
            print_r($errors);
            die();
        }
    }
if (isset($_POST['submit'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $idProof = mysqli_real_escape_string($conn, $_POST['idProof']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $medical = mysqli_real_escape_string($conn, $_POST['medical']);
    $file_name = $_POST['old-image'];
    $query = "UPDATE applyform SET fullname='$fullname', dob='$dob',  gender='$gender', address='$address',  contact='$contact', email='$email', idProof='$idProof',  education='$education',  medical='$medical', img='$file_name'  WHERE id=$sid";

    $result = mysqli_query($conn, $query);

    if ($result) {
        mysqli_close($conn);
        header("Location: view.php");
        exit();
    } else {
        echo "Update Failed: " . mysqli_error($conn);
    }
}
?>
