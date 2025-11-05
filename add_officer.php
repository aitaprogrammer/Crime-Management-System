<?php
require_once 'connection1.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $rank = $_POST['rank'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $district = $_POST['district'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($rank) || empty($contact) || empty($district) || empty($password)) {
        echo "<h3>Error: All fields are required.</h3>";
        echo "<a href='create_officer.html'>Go Back</a>";
        exit();
    }

    // Insert officer into database
    $sql = "INSERT INTO `officers` (`name`, `rank`, `contact`, `passwordd`, `district`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $rank, $contact, $password, $district);

    if ($stmt->execute()) {
        echo "<h3>Officer created successfully!</h3>";
    } else {
        echo "<h3>Error: Unable to create officer.</h3>";
    }

    $stmt->close();
    $conn->close();
    echo "<a href='admin.html'>Go Back</a>";
}
?>
