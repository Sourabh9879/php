<?php

$serverName = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "reglog";

$conn = mysqli_connect($serverName, $db_username, $db_password, $db_name);

if($conn){
    // echo "Databse connected";
} else {
    echo "Database connection failed".mysqli_connect_error();
}
?>