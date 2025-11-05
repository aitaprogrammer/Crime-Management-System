<?php
require_once 'connection1.php'; // Ensure $conn is available

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $caseID = $_POST['caseID'] ?? '';

    if (empty($caseID)) {
        echo "Error: Missing Case ID.";
        exit();
    }

    // Start transaction to ensure atomicity
    $conn->begin_transaction();

    try {
        // Delete from `crime_scenes`
        $deleteScenesSql = "DELETE FROM `crime_scenes` WHERE `related_crimeID` = ?";
        $stmt = $conn->prepare($deleteScenesSql);
        $stmt->bind_param("i", $caseID);
        $stmt->execute();
        $stmt->close();

        // Delete from `suspects`
        $deleteSuspectsSql = "DELETE FROM `suspects` WHERE `CaseID` = ?";
        $stmt = $conn->prepare($deleteSuspectsSql);
        $stmt->bind_param("i", $caseID);
        $stmt->execute();
        $stmt->close();

        // Delete from `victims_witnesses`
        $deleteVictimsSql = "DELETE FROM `victims_witnesses` WHERE `CaseID` = ?";
        $stmt = $conn->prepare($deleteVictimsSql);
        $stmt->bind_param("i", $caseID);
        $stmt->execute();
        $stmt->close();

        // Delete from `cases`
        $deleteCaseSql = "DELETE FROM `cases` WHERE `CaseID` = ?";
        $stmt = $conn->prepare($deleteCaseSql);
        $stmt->bind_param("i", $caseID);
        $stmt->execute();
        $stmt->close();

        // Commit transaction
        $conn->commit();

        echo "<h3>Case ID $caseID and all associated records deleted successfully!</h3>";
        echo "<a href='dashboard.php'>Back to Dashboard</a>";

    } catch (Exception $e) {
        // Rollback transaction if any error occurs
        $conn->rollback();
        echo "<h3>Error deleting report: " . $e->getMessage() . "</h3>";
    }
}

$conn->close();
?>
