<?php
$host = 'localhost';   // Use localhost if MySQL is hosted on the same machine
$user = 'root';        // Default username for XAMPP
$password = '';        // Default password for XAMPP is blank
$dbname = 'portfolio';      // Name of your database

// Create a connection
$conn = mysqli_connect($host, $user, $password, $dbname);

// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>