<?php
// fetch_report.php
require_once 'connection1.php'; // Ensure $conn is available

$caseID = $_GET['caseID'] ?? '';

if (empty($caseID)) {
    echo "No Case ID provided.";
    exit();
}

// Fetch the main case details
$caseSql = "SELECT * FROM `cases` WHERE `CaseID` = ?";
$caseStmt = $conn->prepare($caseSql);
$caseStmt->bind_param("i", $caseID);
$caseStmt->execute();
$caseResult = $caseStmt->get_result();

if ($caseResult->num_rows === 0) {
    echo "No report found with Case ID: " . htmlspecialchars($caseID);
    exit();
}
$caseData = $caseResult->fetch_assoc();

// Fetch related crime scenes
$scenesSql = "SELECT * FROM `crime_scenes` WHERE `related_crimeID` = ?";
$scenesStmt = $conn->prepare($scenesSql);
$scenesStmt->bind_param("i", $caseID);
$scenesStmt->execute();
$scenesResult = $scenesStmt->get_result();
$crimeScenes = $scenesResult->fetch_all(MYSQLI_ASSOC);

// Fetch related suspects
$suspectsSql = "SELECT * FROM `suspects` WHERE `CaseID` = ?";
$suspectsStmt = $conn->prepare($suspectsSql);
$suspectsStmt->bind_param("i", $caseID);
$suspectsStmt->execute();
$suspectsResult = $suspectsStmt->get_result();
$suspects = $suspectsResult->fetch_all(MYSQLI_ASSOC);

// Fetch related victims/witnesses
$victimsSql = "SELECT * FROM `victims_witnesses` WHERE `CaseID` = ?";
$victimsStmt = $conn->prepare($victimsSql);
$victimsStmt->bind_param("i", $caseID);
$victimsStmt->execute();
$victimsResult = $victimsStmt->get_result();
$victims = $victimsResult->fetch_all(MYSQLI_ASSOC);

// Close statements
$caseStmt->close();
$scenesStmt->close();
$suspectsStmt->close();
$victimsStmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Report (Case ID: <?php echo htmlspecialchars($caseID); ?>)</title>
    <style>
        /* ------------------ CSS Styles ------------------ */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 20px;
        }
        form {
            background-color: #fff;
            padding: 20px;
            width: 70%;
            margin: 0 auto;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        h2, h3 {
            color: #333;
        }
        label {
            display: inline-block;
            margin-top: 10px;
            font-weight: bold;
            width: 130px;
        }
        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 85%;
            padding: 6px;
            margin: 6px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button[type="submit"],
        button[type="button"] {
            margin-top: 10px;
            padding: 8px 16px;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
        }
        button[type="submit"]:hover,
        button[type="button"]:hover {
            background-color: #0056b3;
        }
        .crimeScene,
        .suspect,
        .victim {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        /* ------------------ End of CSS ------------------ */
    </style>
</head>
<body>
    <h2>Edit Report (Case ID: <?php echo htmlspecialchars($caseID); ?>)</h2>
    <form action="update_report.php" method="post">
        <!-- Hidden field to pass Case ID -->
        <input type="hidden" name="CaseID" value="<?php echo htmlspecialchars($caseID); ?>">

        <!-- Main Case Details -->
        <h3>Main Case Details</h3>
        <label for="crimeType">Crime Type:</label>
        <select name="crimeType" id="crimeType" required>
            <?php
            $crimeTypes = [
                "PersonalCrimes",
                "CrimesAgainstProperty",
                "WhiteCollarCrimes",
                "OrganizedCrime",
                "Cybercrime",
                "PublicOrderCrimes",
                "EnvironmentalCrimes"
            ];
            foreach ($crimeTypes as $type) {
                $selected = ($caseData['CrimeType'] === $type) ? 'selected' : '';
                echo "<option value=\"$type\" $selected>$type</option>";
            }
            ?>
        </select>
        <br><br>

        <label for="description">Description:</label><br>
        <textarea name="description" id="description" rows="4" cols="50"><?php
            echo htmlspecialchars($caseData['description']);
        ?></textarea>
        <br><br>

        <label for="status">Status:</label>
        <select name="status" id="status" required>
            <?php
            $statuses = ["Open", "In Progress", "Closed", "Resolved"];
            foreach ($statuses as $status) {
                $selected = ($caseData['status'] === $status) ? 'selected' : '';
                echo "<option value=\"$status\" $selected>$status</option>";
            }
            ?>
        </select>
        <br><br>

        <label for="district">District:</label>
        <input type="text" name="district" id="district"
               value="<?php echo htmlspecialchars($caseData['district']); ?>" required>
        <br><br>

        <!-- Crime Scenes -->
        <h3>Crime Scenes</h3>
        <div id="crimeScenesContainer">
            <?php foreach ($crimeScenes as $index => $scene): ?>
                <div class="crimeScene">
                    <label for="scene_location_<?php echo $index; ?>">Location:</label>
                    <input type="text" name="scene_location[]" id="scene_location_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($scene['location']); ?>" required>
                    <br>

                    <label for="scene_description_<?php echo $index; ?>">Description:</label>
                    <textarea name="scene_description[]" id="scene_description_<?php echo $index; ?>" rows="3" cols="50" required><?php
                        echo htmlspecialchars($scene['description']);
                    ?></textarea>
                    <br><br>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" onclick="addCrimeScene()">Add Another Crime Scene</button>
        <br><br>

        <!-- Suspects -->
        <h3>Suspects</h3>
        <div id="suspectsContainer">
            <?php foreach ($suspects as $index => $suspect): ?>
                <div class="suspect">
                    <label for="suspect_id_<?php echo $index; ?>">CNIC:</label>
                    <input type="text" name="suspect_id[]" id="suspect_id_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($suspect['Suspect cnic']); ?>" required>
                    <br>

                    <label for="suspect_name_<?php echo $index; ?>">Name:</label>
                    <input type="text" name="suspect_name[]" id="suspect_name_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($suspect['name']); ?>" required>
                    <br>

                    <label for="suspect_age_<?php echo $index; ?>">Age:</label>
                    <input type="number" name="suspect_age[]" id="suspect_age_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($suspect['age']); ?>" required>
                    <br>

                    <label for="suspect_address_<?php echo $index; ?>">Address:</label>
                    <input type="text" name="suspect_address[]" id="suspect_address_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($suspect['address']); ?>" required>
                    <br>

                    <label for="suspect_history_<?php echo $index; ?>">History:</label>
                    <textarea name="suspect_history[]" id="suspect_history_<?php echo $index; ?>" rows="3" cols="50" required><?php
                        echo htmlspecialchars($suspect['history']);
                    ?></textarea>
                    <br><br>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" onclick="addSuspect()">Add Another Suspect</button>
        <br><br>

        <!-- Victims/Witnesses -->
        <h3>Victims/Witnesses</h3>
        <div id="victimsContainer">
            <?php foreach ($victims as $index => $victim): ?>
                <div class="victim">
                    <label for="person_id_<?php echo $index; ?>">CNIC:</label>
                    <input type="text" name="person_id[]" id="person_id_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($victim['Person cnic']); ?>" required>
                    <br>

                    <label for="victim_name_<?php echo $index; ?>">Name:</label>
                    <input type="text" name="victim_name[]" id="victim_name_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($victim['name']); ?>" required>
                    <br>

                    <label for="victim_age_<?php echo $index; ?>">Age:</label>
                    <input type="number" name="victim_age[]" id="victim_age_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($victim['age']); ?>" required>
                    <br>

                    <label for="victim_contact_<?php echo $index; ?>">Contact:</label>
                    <input type="text" name="victim_contact[]" id="victim_contact_<?php echo $index; ?>"
                           value="<?php echo htmlspecialchars($victim['contact']); ?>" required>
                    <br>

                    <label for="victim_statement_<?php echo $index; ?>">Statement:</label>
                    <textarea name="victim_statement[]" id="victim_statement_<?php echo $index; ?>" rows="3" cols="50" required><?php
                        echo htmlspecialchars($victim['statement']);
                    ?></textarea>
                    <br><br>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" onclick="addVictim()">Add Another Victim</button>
        <br><br>

        <!-- Submit Button -->
        <button type="submit">Update Report</button>
    </form>

    <script>
        // Add another crime scene
        function addCrimeScene() {
            const container = document.getElementById("crimeScenesContainer");
            const newScene = document.createElement("div");
            newScene.classList.add("crimeScene");
            newScene.innerHTML = `
                <label>Location:</label>
                <input type="text" name="scene_location[]" required>
                <br>
                <label>Description:</label>
                <textarea name="scene_description[]" rows="3" cols="50" required></textarea>
                <br><br>
            `;
            container.appendChild(newScene);
        }

        // Add another suspect
        function addSuspect() {
            const container = document.getElementById("suspectsContainer");
            const newSuspect = document.createElement("div");
            newSuspect.classList.add("suspect");
            newSuspect.innerHTML = `
                <label>CNIC:</label>
                <input type="text" name="suspect_id[]" required>
                <br>
                <label>Name:</label>
                <input type="text" name="suspect_name[]" required>
                <br>
                <label>Age:</label>
                <input type="number" name="suspect_age[]" required>
                <br>
                <label>Address:</label>
                <input type="text" name="suspect_address[]" required>
                <br>
                <label>History:</label>
                <textarea name="suspect_history[]" rows="3" cols="50" required></textarea>
                <br><br>
            `;
            container.appendChild(newSuspect);
        }

        // Add another victim
        function addVictim() {
            const container = document.getElementById("victimsContainer");
            const newVictim = document.createElement("div");
            newVictim.classList.add("victim");
            newVictim.innerHTML = `
                <label>CNIC:</label>
                <input type="text" name="person_id[]" required>
                <br>
                <label>Name:</label>
                <input type="text" name="victim_name[]" required>
                <br>
                <label>Age:</label>
                <input type="number" name="victim_age[]" required>
                <br>
                <label>Contact:</label>
                <input type="text" name="victim_contact[]" required>
                <br>
                <label>Statement:</label>
                <textarea name="victim_statement[]" rows="3" cols="50" required></textarea>
                <br><br>
            `;
            container.appendChild(newVictim);
        }
    </script>
</body>
</html>
