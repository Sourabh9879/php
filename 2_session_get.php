<?php 

session_start();
if(isset($_SESSION['name'])){


echo "Welcome " . $_SESSION['name'];
echo "<br>";
echo "Your age is " . $_SESSION['age'];
echo "<br>";
}
else{
    echo " first set the session variables to see this page.";
}


?>