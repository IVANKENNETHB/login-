<?php

    $db_server = "localhost";
    $db_user = "root";
    $db_pass = trim("4865   "); // <-- ensure this matches your MySQL root password
    // you can replace the above with the correct password, e.g. $db_pass = "";
    $db_name = "login";

    // throw exceptions on mysqli errors to get clearer messages during development
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = mysqli_connect($db_server,
                            $db_user,
                            $db_pass,
                            $db_name);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
   
    
    $date = isset($_POST['date']) ? $conn->real_escape_string($_POST['date']) : null;
    
?>