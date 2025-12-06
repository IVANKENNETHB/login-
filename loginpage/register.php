<?php

include 'connect.php';
if(isset($_POST['fName'])){
    $FirstName=$_POST['fName'];
    $LastName=$_POST['lName'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $checkEmail="SELECT * From users where Email='$email'";
    $result=$conn->query($checkEmail);
    if($result ->num_rows>0){
        echo " Email Address Already Exists !!";
    }
    else{
        $insertQuery="INSERT INTO users(FirstName,LastName,Email,Password) VALUES ('$FirstName','$LastName','$Email','$password')";
    if($conn->query($insertQuery)==TRUE){
        header("location: index.php");
    
    }
    else{
        echo "Error:".$conn->error;
    }

    }
}
if(isset($_POST['email'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $sql="SELECT * FROM users WHERE Email='$email' and Password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['eamil']=$row['email'];
        header("location: homepage.php");
        exit();
    }
    else{
        echo "Not found, Incorrect password or email";
    }
}
?>