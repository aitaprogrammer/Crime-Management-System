<?php
// connection.php -- ONLY DB connection

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "crimetrackdb";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
