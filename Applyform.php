<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driving License Application Form</title>
    <link rel="stylesheet" href="Applyform.css">



</head>

<body>

    <h2>Driving License Application Form</h2>

    <form id="form-action" class="form-action" action="save.php" method="POST" enctype="multipart/form-data"
        name="uploadFile">
        <label for="fullName">Full Name:</label>
        <input type="text" id="fullName" name="fullname" required>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="">--Select--</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label for="address">Residential Address:</label>
        <textarea id="address" name="address" rows="3" required></textarea>

        <label for="contact">Contact Number:</label>
        <input type="tel" id="contact" name="contact" required pattern="[0-9]{10}">

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>

        <label for="idProof">ID Proof (type and number):</label>
        <input type="text" id="idProof" name="idProof" required>

        <label for="education">Education Qualification:</label>
        <input type="text" id="education" name="education" placeholder="e.g., 8th Grade Pass" required>

        <label for="medical">Medical Certificate Number (if any):</label>
        <input type="text" id="medical" name="medical">

        <div class="form-group">
            <label>Your Photo:</label>
            <input type="file" name="img" accept="jpg,jpeg,png" class="form-control">
        </div>

        <button><input type="submit" name="submit" class="btn btn-success" value="Submit"></button>
        <button><input type="reset" name="reset" class="btn btn-primary" value="Reset"></button>
        
        <div id="result"></div>

    </form>



</body>

</html>