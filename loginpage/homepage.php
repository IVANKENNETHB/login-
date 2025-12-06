
<?php
session_start();
include("connect.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
</head>
<body>
    <div style="text-align:center; padding:15px" >
    <p style="font-size:50px; font-weight:bold">
       HELLo <?php
       if(isset($_SESSION['Email'])){
        $email=$_SESSION['Email'];
        $query=mysqli_query($conn,"SELECT users.* FROM 'users' WHERE users.Email='$email'");
        while($row=mysqli_fetch_array($query)){
            echo $row['FirstName'].' '.$row['LastName'];
        }

       }
       ?>
    </p>
</div>
</body>
</html>