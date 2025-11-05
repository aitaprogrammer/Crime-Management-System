<?php
require_once 'connection1.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $officer_id = $_POST['officer_id'] ?? '';

    if (empty($officer_id) || !is_numeric($officer_id)) {
        echo "<h3>Error: A valid Officer ID is required.</h3>";
        echo "<a href='delete_officer.html'>Go Back</a>";
        exit();
    }

    // Check if officer exists
    $checkSql = "SELECT * FROM `officers` WHERE `officer_id` = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $officer_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 0) {
        echo "<h3>Error: Officer with ID $officer_id does not exist.</h3>";
        echo "<a href='delete_officer.html'>Go Back</a>";
    } else {
        // Delete the officer
        $deleteSql = "DELETE FROM `officers` WHERE `officer_id` = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $officer_id);

        if ($deleteStmt->execute()) {
            echo "<h3>Officer deleted successfully!</h3>";
        } else {
            echo "<h3>Error: Unable to delete officer.</h3>";
        }

        $deleteStmt->close();
    }

    $checkStmt->close();
    $conn->close();
    echo "<a href='admin.html'>Go Back</a>";
}
?>
