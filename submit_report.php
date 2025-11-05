<?php
// Database connection details
$servername = "localhost";
$username = "root"; // Replace with your DB username
$password = "";     // Replace with your DB password
$dbname = "crimetrackdb";

// Create a connection to the MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate form input
    $crimeType = $conn->real_escape_string($_POST['crimetype']);
    $status = $conn->real_escape_string($_POST['status']);
    $description = $conn->real_escape_string($_POST['description']);
    $district = $conn->real_escape_string($_POST['district']);

    // Insert data into the `cases` table
    $stmt = $conn->prepare("INSERT INTO cases (CrimeType, description, status, district) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $crimeType, $description, $status, $district);

    if ($stmt->execute()) {
        // Get the last inserted case ID
        $caseID = $conn->insert_id;

        // Handle crime scene data (assuming multiple entries)
        if (!empty($_POST['scene_location']) && is_array($_POST['scene_location'])) {
            $sceneCount = count($_POST['scene_location']);
            $sceneStmt = $conn->prepare("INSERT INTO crime_scenes (location, description, related_crimeID) VALUES (?, ?, ?)");
            for ($i = 0; $i < $sceneCount; $i++) {
                $sceneLocation = $conn->real_escape_string($_POST['scene_location'][$i]);
                $sceneDescription = $conn->real_escape_string($_POST['scene_description'][$i]);
                $sceneStmt->bind_param("ssi", $sceneLocation, $sceneDescription, $caseID);
                $sceneStmt->execute();
            }
            $sceneStmt->close();
        }

        // Handle suspect data
        if (!empty($_POST['suspect_id']) && is_array($_POST['suspect_id'])) {
            $suspectCount = count($_POST['suspect_id']);
            $suspectStmt = $conn->prepare("INSERT INTO suspects (`Suspect cnic`, name, age, address, history, association_with_crime, CaseID) VALUES (?, ?, ?, ?, ?, ?, ?)");
            for ($i = 0; $i < $suspectCount; $i++) {
                $suspectID = $conn->real_escape_string($_POST['suspect_id'][$i]);
                $suspectName = $conn->real_escape_string($_POST['suspect_name'][$i]);
                $suspectAge = (int)$_POST['suspect_age'][$i];
                $suspectAddress = $conn->real_escape_string($_POST['suspect_address'][$i]);
                $suspectHistory = $conn->real_escape_string($_POST['suspect_history'][$i]);
                $suspectAssociation = $conn->real_escape_string($_POST['suspect_association'][$i]);

                // Check for duplicate suspect entry
                $checkStmt = $conn->prepare("SELECT `Suspect cnic` FROM suspects WHERE `Suspect cnic` = ?");
                $checkStmt->bind_param("s", $suspectID);
                $checkStmt->execute();
                $checkStmt->store_result();

                if ($checkStmt->num_rows == 0) {
                    $suspectStmt->bind_param("ssisssi", $suspectID, $suspectName, $suspectAge, $suspectAddress, $suspectHistory, $suspectAssociation, $caseID);
                    $suspectStmt->execute();
                } else {
                    error_log("Suspect with CNIC $suspectID already exists. Skipping insertion.");
                }

                $checkStmt->close();
            }
            $suspectStmt->close();
        }

        // Handle victim data
        if (!empty($_POST['person_id']) && is_array($_POST['person_id'])) {
            $victimCount = count($_POST['person_id']);
            $victimStmt = $conn->prepare("INSERT INTO victims_witnesses (`Person cnic`, name, age, contact, statement, CaseID) VALUES (?, ?, ?, ?, ?, ?)");
            for ($i = 0; $i < $victimCount; $i++) {
                $personID = $conn->real_escape_string($_POST['person_id'][$i]);
                $victimName = $conn->real_escape_string($_POST['victim_name'][$i]);
                $victimAge = (int)$_POST['victim_age'][$i];
                $victimContact = $conn->real_escape_string($_POST['victim_contact'][$i]);
                $victimStatement = $conn->real_escape_string($_POST['victim_statement'][$i]);

                // Check for duplicate victim entry
                $checkStmt = $conn->prepare("SELECT `Person cnic` FROM victims_witnesses WHERE `Person cnic` = ?");
                $checkStmt->bind_param("s", $personID);
                $checkStmt->execute();
                $checkStmt->store_result();

                if ($checkStmt->num_rows == 0) {
                    $victimStmt->bind_param("ssissi", $personID, $victimName, $victimAge, $victimContact, $victimStatement, $caseID);
                    $victimStmt->execute();
                } else {
                    error_log("Victim/Witness with CNIC $personID already exists. Skipping insertion.");
                }

                $checkStmt->close();
            }
            $victimStmt->close();
        }

        // Redirect to dashboard or success page
        header("Location: dashboard.php?district=" . urlencode($district));
        exit();

    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the main statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
