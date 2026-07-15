<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>View</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#myInput").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#myTable tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
    <link rel="stylesheet" href="Applyform.css">
</head>
<body>
    <div class="container">
        <center><h3><b>Display All Data...</b></h3></center>
        <div class="row">
            <div class="col-md-4">
                <input type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#myModal" value="ADD NEW DATA">
            </div>
            <div class="col-md-5"></div>
            <div class="col-md-3">
                <input type="text" id="myInput" placeholder="Search">
            </div>
        </div>
		
        <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
					
					
					

                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"></h4>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <h2>Driving License Application Form</h2>

    <form  id="form-action" class="form-action" action="save.php" method="POST" enctype="multipart/form-data" name="uploadFile">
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
        <label> Student Photo/label>
        <input type="file" name="img" accept=".jpg,.png,.jpeg"><br>
        </div>

      <button><input type="submit" name="submit" class="btn btn-success" value="Submit"></button>
      <button><input type="reset" name="reset" class="btn btn-primary" value="Reset"></button>

        <div id="result"></div>
    </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
        
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Sr.No</th>
            <th>fullname</th>
            <th>dob</th>
            <th>gender</th>
            <th>address</th>
            <th>contact</th>
            <th>email</th>
            <th>idProof</th>
            <th>education</th>
            <th>medical</th>
            <th>img</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody id="myTable">
        <?php
        // include "connection.php";
        include("process\connection.php");
        $count = 1;
        $query = "Select * from applyform";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            // $count = $count + 1;
            // print_r($row);exit;
        ?>
            <tr>
                <td><?php echo $count; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['dob']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['contact']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['idProof']; ?></td>
                <td><?php echo $row['education']; ?></td>
                <td><?php echo $row['medical']; ?></td>
    
                
                <td><img src="images/<?php echo $row['img']; ?>" height="70px" width="80px"></td>
                <td><a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Edit</a></td>
                <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a></td>
            </tr>
 <?php $count++;}?>
 
 </tbody>
 </table>
            <center>
                <a href="download.php" class="btn btn-danger">Download Code</a>
            </center>
        </div>
    </body>
</html>
