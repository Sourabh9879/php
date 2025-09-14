<?php 

session_start();
$_SESSION['name'] = "John";
$_SESSION['age'] = 25;
echo "Session variables are set.";

?>