<?php
require_once 'connection1.php'; // Ensure $conn is available

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $caseID      = $_POST['CaseID']      ?? '';
    $crimeType   = $_POST['crimeType']   ?? '';
    $description = $_POST['description'] ?? '';
    $status      = $_POST['status']      ?? '';
    $district    = $_POST['district']    ?? '';

    if (empty($caseID)) {
        echo "Error: Missing Case ID.";
        exit();
    }

    // Update 'cases' table
    $sql = "
        UPDATE `cases`
        SET `CrimeType` = ?,
            `description` = ?,
            `status` = ?,
            `district` = ?
        WHERE `CaseID` = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $crimeType, $description, $status, $district, $caseID);

    if ($stmt->execute()) {
        echo "<h3>Case details updated successfully!</h3>";
    } else {
        echo "Error updating case: " . $stmt->error;
    }
    $stmt->close();

    // Update 'crime_scenes' table
    if (!empty($_POST['scene_location']) && is_array($_POST['scene_location'])) {
        $sceneCount = count($_POST['scene_location']);
        $deleteScenesSql = "DELETE FROM `crime_scenes` WHERE `related_crimeID` = ?";
        $deleteStmt = $conn->prepare($deleteScenesSql);
        $deleteStmt->bind_param("i", $caseID);
        $deleteStmt->execute();
        $deleteStmt->close();

        $insertSceneSql = "INSERT INTO `crime_scenes` (location, description, related_crimeID) VALUES (?, ?, ?)";
        $insertSceneStmt = $conn->prepare($insertSceneSql);

        for ($i = 0; $i < $sceneCount; $i++) {
            $location = $_POST['scene_location'][$i];
            $description = $_POST['scene_description'][$i];
            $insertSceneStmt->bind_param("ssi", $location, $description, $caseID);
            $insertSceneStmt->execute();
        }
        $insertSceneStmt->close();
        echo "<h3>Crime scenes updated successfully!</h3>";
    }

    // Update 'suspects' table
if (!empty($_POST['suspect_id']) && is_array($_POST['suspect_id'])) {
    $suspectCount = count($_POST['suspect_id']);
    
    // Delete existing suspects for this case
    $deleteSuspectsSql = "DELETE FROM `suspects` WHERE `CaseID` = ?";
    $deleteStmt = $conn->prepare($deleteSuspectsSql);
    $deleteStmt->bind_param("i", $caseID);
    $deleteStmt->execute();
    $deleteStmt->close();

    // Insert updated suspects
    $insertSuspectSql = "
        INSERT INTO `suspects`
        (`Suspect cnic`, `name`, `age`, `address`, `history`, `association_with_crime`, `CaseID`)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ";
    $insertSuspectStmt = $conn->prepare($insertSuspectSql);

    for ($i = 0; $i < $suspectCount; $i++) {
        $cnic          = $_POST['suspect_id'][$i] ?? null;
        $name          = $_POST['suspect_name'][$i] ?? null;
        $age           = $_POST['suspect_age'][$i] ?? null;
        $address       = $_POST['suspect_address'][$i] ?? null;
        $history       = $_POST['suspect_history'][$i] ?? null;
        $association   = $_POST['suspect_association'][$i] ?? ''; // Default to empty string if not provided

        $insertSuspectStmt->bind_param(
            "ssisssi",
            $cnic,
            $name,
            $age,
            $address,
            $history,
            $association,
            $caseID
        );
        $insertSuspectStmt->execute();
    }
    $insertSuspectStmt->close();
    echo "<h3>Suspects updated successfully!</h3>";
}
    // Update 'victims_witnesses' table
    if (!empty($_POST['person_id']) && is_array($_POST['person_id'])) {
        $victimCount = count($_POST['person_id']);
        $deleteVictimsSql = "DELETE FROM `victims_witnesses` WHERE `CaseID` = ?";
        $deleteStmt = $conn->prepare($deleteVictimsSql);
        $deleteStmt->bind_param("i", $caseID);
        $deleteStmt->execute();
        $deleteStmt->close();

        $insertVictimSql = "
            INSERT INTO `victims_witnesses`
            (`Person cnic`, `name`, `age`, `contact`, `statement`, `CaseID`)
            VALUES (?, ?, ?, ?, ?, ?)
        ";
        $insertVictimStmt = $conn->prepare($insertVictimSql);

        for ($i = 0; $i < $victimCount; $i++) {
            $cnic = $_POST['person_id'][$i];
            $name = $_POST['victim_name'][$i];
            $age = (int)$_POST['victim_age'][$i];
            $contact = $_POST['victim_contact'][$i];
            $statement = $_POST['victim_statement'][$i];

            $insertVictimStmt->bind_param("ssissi", $cnic, $name, $age, $contact, $statement, $caseID);
            $insertVictimStmt->execute();
        }
        $insertVictimStmt->close();
        echo "<h3>Victims/Witnesses updated successfully!</h3>";
    }

    echo "<a href='dashboard.php?district=" . urlencode($district) . "'>Back to Dashboard</a>";
}
$conn->close();
?>
