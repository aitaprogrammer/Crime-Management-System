<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crimetrackdb";

// Create a connection to the MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve officer_id from URL
if (isset($_GET['officer_id'])) {
    $officer_id = $conn->real_escape_string($_GET['officer_id']);

    // Query to fetch case IDs assigned to the officer
    $caseAssignmentsQuery = "SELECT `case_id` FROM `case_assignments` WHERE `officer_id` = ?";
    $stmt = $conn->prepare($caseAssignmentsQuery);
    $stmt->bind_param("s", $officer_id);
    $stmt->execute();
    $caseAssignmentsResult = $stmt->get_result();

    $casesData = [];
    while ($case = $caseAssignmentsResult->fetch_assoc()) {
        $case_id = $case['case_id'];

        // Query to fetch case details
        $caseQuery = "SELECT * FROM `cases` WHERE `CaseID` = ?";
        $caseStmt = $conn->prepare($caseQuery);
        $caseStmt->bind_param("s", $case_id);
        $caseStmt->execute();
        $caseResult = $caseStmt->get_result();
        $caseDetails = $caseResult->fetch_assoc();

        // Query to fetch crime scene details
        $crimeSceneQuery = "SELECT * FROM `crime_scenes` WHERE `related_crimeID` = ?";
        $crimeSceneStmt = $conn->prepare($crimeSceneQuery);
        $crimeSceneStmt->bind_param("s", $case_id);
        $crimeSceneStmt->execute();
        $crimeSceneResult = $crimeSceneStmt->get_result();
        $crimeSceneDetails = $crimeSceneResult->fetch_all(MYSQLI_ASSOC);

        // Query to fetch victim/witness details
        $victimsWitnessesQuery = "SELECT * FROM `victims_witnesses` WHERE `CaseID` = ?";
        $victimsWitnessesStmt = $conn->prepare($victimsWitnessesQuery);
        $victimsWitnessesStmt->bind_param("s", $case_id);
        $victimsWitnessesStmt->execute();
        $victimsWitnessesResult = $victimsWitnessesStmt->get_result();
        $victimsWitnessesDetails = $victimsWitnessesResult->fetch_all(MYSQLI_ASSOC);

        // Query to fetch suspects details
        $suspectsQuery = "SELECT * FROM `suspects` WHERE `CaseID` = ?";
        $suspectsStmt = $conn->prepare($suspectsQuery);
        $suspectsStmt->bind_param("s", $case_id);
        $suspectsStmt->execute();
        $suspectsResult = $suspectsStmt->get_result();
        $suspectsDetails = $suspectsResult->fetch_all(MYSQLI_ASSOC);

        // Combine data
        $casesData[] = [
            'case' => $caseDetails,
            'crime_scene' => $crimeSceneDetails,
            'victims_witnesses' => $victimsWitnessesDetails,
            'suspects' => $suspectsDetails
        ];
    }
} else {
    echo "Officer ID not provided!";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officer Dashboard</title>
    <style>
      /* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial', sans-serif;
}

/* Container Layout */
.container {
    display: flex;
    height: 100vh;
    background-color: #f4f4f9;
}

/* Sidebar Styling */
.sidebar {
    width: 20%;
    background-color: #2c3e50;
    color: #ecf0f1;
    padding: 20px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin: 20px 0;
}

.sidebar ul li a {
    color: #ecf0f1;
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
    display: block;
    padding: 10px;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.sidebar ul li a:hover {
    background-color: #34495e;
}

/* Main Panel Styling */
.main-panel {
    flex: 1;
    padding: 20px;
    background-color: #ecf0f1;
    overflow-y: auto;
}

.main-panel h1 {
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 28px;
}

/* Assigned Cases Section */
.assigned-cases h2 {
    margin-bottom: 10px;
    color: #2980b9;
    font-size: 24px;
}

.assigned-cases ul {
    list-style: none;
    padding: 0;
}

.assigned-cases ul li {
    background-color: #fff;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.assigned-cases ul li h2 {
    margin-bottom: 15px;
    font-size: 22px;
    color: #34495e;
    text-transform: uppercase;
}

.assigned-cases ul li h4 {
    margin-top: 15px;
    font-size: 18px;
    color: #2980b9;
}

.assigned-cases ul li ul {
    list-style-type: disc;
    margin-left: 20px;
    margin-top: 10px;
}

.assigned-cases ul li ul li {
    margin-bottom: 10px;
}

.assigned-cases ul li ul li p {
    margin: 0;
    font-size: 14px;
    color: #2c3e50;
}

/* Scrollbar Styling */
.main-panel {
    scrollbar-width: thin;
    scrollbar-color: #2980b9 #ecf0f1;
}

.main-panel::-webkit-scrollbar {
    width: 8px;
}

.main-panel::-webkit-scrollbar-thumb {
    background-color: #2980b9;
    border-radius: 4px;
}

.main-panel::-webkit-scrollbar-track {
    background-color: #ecf0f1;
}

    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <ul>
                <li><a href="#">Dashboard</a></li>
                <li><a href="#">Assigned Cases</a></li>
                <li><a href="#">Task List</a></li>
            </ul>
        </div>
        <div class="main-panel">
            <h1>Officer Dashboard</h1>
            <div class="assigned-cases">
                <h2>Assigned Cases</h2>
                <ul>
                    <?php if (!empty($casesData)): ?>
                        <?php foreach ($casesData as $caseData): ?>
                            <li>
                                <h2>Case ID: <?= htmlspecialchars($caseData['case']['CaseID']); ?></h2>
                                <p><strong>Crime Type:</strong> <?= htmlspecialchars($caseData['case']['CrimeType']); ?></p>
                                <p><strong>Description:</strong> <?= htmlspecialchars($caseData['case']['description']); ?></p>
                                <p><strong>Status:</strong> <?= htmlspecialchars($caseData['case']['status']); ?></p>
                                <p><strong>District:</strong> <?= htmlspecialchars($caseData['case']['district']); ?></p>

                                <h4>Crime Scenes:</h4>
                                <ul>
                                    <?php foreach ($caseData['crime_scene'] as $scene): ?>
                                        <li>
                                            <p><strong>Scene ID:</strong> <?= htmlspecialchars($scene['SceneID']); ?></p>
                                            <p><strong>Location:</strong> <?= htmlspecialchars($scene['location']); ?></p>
                                            <p><strong>Description:</strong> <?= htmlspecialchars($scene['description']); ?></p>
                                            <p><strong>Date:</strong> <?= htmlspecialchars($scene['date']); ?></p>
                                            <p><strong>District:</strong> <?= htmlspecialchars($scene['district']); ?></p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <h4>Victims and Witnesses:</h4>
                                <ul>
                                    <?php foreach ($caseData['victims_witnesses'] as $person): ?>
                                        <li>
                                            <p><strong>Name:</strong> <?= htmlspecialchars($person['name']); ?></p>
                                            <p><strong>Age:</strong> <?= htmlspecialchars($person['age']); ?></p>
                                            <p><strong>Contact:</strong> <?= htmlspecialchars($person['contact']); ?></p>
                                            <p><strong>Statement:</strong> <?= htmlspecialchars($person['statement']); ?></p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <h4>Suspects:</h4>
                                <ul>
                                    <?php foreach ($caseData['suspects'] as $suspect): ?>
                                        <li>
                                            <p><strong>CNIC:</strong> <?= htmlspecialchars($suspect['Suspect cnic']); ?></p>
                                            <p><strong>Name:</strong> <?= htmlspecialchars($suspect['name']); ?></p>
                                            <p><strong>Age:</strong> <?= htmlspecialchars($suspect['age']); ?></p>
                                            <p><strong>Address:</strong> <?= htmlspecialchars($suspect['address']); ?></p>
                                            <p><strong>History:</strong> <?= htmlspecialchars($suspect['history']); ?></p>
                                            <p><strong>Association with Crime:</strong> <?= htmlspecialchars($suspect['association_with_crime']); ?></p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <button onclick="updateCase(<?= htmlspecialchars($caseData['case']['CaseID']); ?>)">Update Case</button>
    <button onclick="deleteCase(<?= htmlspecialchars($caseData['case']['CaseID']); ?>)">Delete Case</button>

                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No cases assigned.</li>
                    <?php endif; ?>
                </ul>
                <button onclick="location.href='index.html'">Go home</button>
            </div>
        </div>
    </div>
</body>
</html>
