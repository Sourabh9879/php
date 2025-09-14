<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
        }
        form {
            display: inline-block;
            text-align: left;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        #message {
            color: red;
            font-weight: bold;
        }
        a{
            text-decoration: none;
            color: #007bff;
            padding-left: 145px; 
        }
    </style>
</head>
<body>
<?php
include "config.php";

// Check if the form is submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture the form inputs
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<div id='message'>Passwords do not match!</div>";
        exit;
    }

    // Check if the username or email already exists in the database
    $stmt = $conn->prepare("SELECT * FROM `user` WHERE `username` = ? OR `email` = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If a user with the same username or email exists
    if ($result->num_rows > 0) {
        echo "<div id='message'>Username or Email already exists!</div>";
        $stmt->close();
        exit;
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Use prepared statements to insert the new user into the database
    $stmt = $conn->prepare("INSERT INTO `user` (`username`, `email`, `password`) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password); // sss means three strings

    // Execute the query and check for success
    if ($stmt->execute()) {
        echo "<div id='message'>User successfully registered!</div>";
    } else {
        echo "<div id='message'>Error: " . $stmt->error . "</div>";
    }

    // Close the statement
    $stmt->close();
}
?>

    <h1>Registration</h1>
    <form action="signup.php" autocomplete="off" method="post">
        <label for="username">Username : </label>
        <input type="text" name="username" id="username" required><br>

        <label for="email">Email : </label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Password : </label>
        <input type="password" name="password" id="password" required><br>

        <label for="confirmpassword">Confirm Password : </label>
        <input type="password" name="confirm_password" id="confirm_password" required><br>

        <button type="submit" name="submit">Register</button><br><br>
        <a href="login.php">Login</a>
    </form>
</body>
</html>
