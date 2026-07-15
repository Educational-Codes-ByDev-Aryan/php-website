<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Data</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7onXzYCSyN4QVgPJMZTzKdvLUuJ/o" crossorigin="anonymous">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css"
        integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXSjP" crossorigin="anonymous">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"
        integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa"
        crossorigin="anonymous"></script>
</head>

<?php
include("connection.php");
error_reporting(0);

$sid = $_GET['id'];
$query = "SELECT * FROM applyform WHERE id='$sid'";
$result = mysqli_query($conn, $query) or die('Query Failed...');
$row = mysqli_fetch_assoc($result);
?>

<body>
    <link rel="stylesheet" href="Applyform.css">

    <div class="container"><br>
        <div class="row">
            <div class="col-sm-12 col-md-3 col-lg-3"></div>
            <div class="col-sm-12 col-md-6 col-lg-6">

                <form method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="fullName">Full Name:</label>
                        <input class="form-control" type="text" id="fullName" name="fullname"
                            value="<?php echo $row['fullname']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth:</label>
                        <input type="date" id="dob" name="dob" value="<?php echo $row['dob']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender:</label>
                        <select id="gender" name="gender" required>
                            <option value="0">--Select--</option>
                            <option <?php if($row['gender']=='Male') echo 'selected'; ?> value="Male">Male</option>
                            <option <?php if($row['gender']=='Female') echo 'selected'; ?> value="Female">Female</option>
                            <option <?php if($row['gender']=='Other') echo 'selected'; ?> value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="address">Residential Address:</label>
                        <input type="text" id="address" name="address" value="<?php echo $row['address']; ?>">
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
                        <label for="idProof">ID Proof (type and number):</label>
                        <input type="text" id="idProof" name="idProof" value="<?php echo $row['idProof']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="education">Education Qualification:</label>
                        <input type="text" id="education" name="education" value="<?php echo $row['education']; ?>" placeholder="e.g., 8th Grade Pass" required>
                    </div>

                    <div class="form-group">
                        <label for="medical">Medical Certificate Number (if any):</label>
                        <input type="text" id="medical" name="medical" value="<?php echo $row['medical']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Your Photo:</label>
                        <input type="file" name="new-img" class="form-control">
                        <img src="images/<?php echo $row['img']; ?>" height="80px">
                        <input type="hidden" name="old-image" value="<?php echo $row['img']; ?>">
                    </div>

                    <center>
                        <input type="submit" name="submit" class="btn btn-success" value="Update">
                        <a class="btn btn-primary" href="view.php">View</a>
                    </center>

                </form>

            </div>
        </div>
    </div>
</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $idProof = $_POST['idProof'];
    $education = $_POST['education'];
    $medical = $_POST['medical'];

    // Image handling
    if (!empty($_FILES['new-img']['name'])) {
        $file_name = $_FILES['new-img']['name'];
        $file_tmp = $_FILES['new-img']['tmp_name'];
        $file_size = $_FILES['new-img']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = array("jpeg", "jpg", "png", "JPG");

        if (!in_array($file_ext, $allowed_extensions)) {
            die("Invalid file type. Only JPG, JPEG, PNG allowed.");
        }

        if ($file_size > 2 * 1024 * 1024) {
            die("File size must be 2MB or less.");
        }

        move_uploaded_file($file_tmp, "images/" . $file_name);
    } else {
        $file_name = $_POST['old-image'];
    }

    // Update Query
    $update_query = "UPDATE applyform SET fullname='$fullname', dob='$dob', gender='$gender',
                     address='$address', contact='$contact', email='$email', idProof='$idProof',
                     education='$education', medical='$medical', img='$file_name' WHERE id=$sid";

    $result = mysqli_query($conn, $update_query) or die("Update Failed.");

    mysqli_close($conn);
    header("Location: view.php");
    exit;
}
?>
