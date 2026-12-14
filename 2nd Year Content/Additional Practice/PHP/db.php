<?php
$servername = "localhost";   // XAMPP server
$username = "root";          // username
$password = "";              // password (empty)
$dbname = "social_media";    //database yaka

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>


