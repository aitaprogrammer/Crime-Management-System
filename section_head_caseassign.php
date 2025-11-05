<?php

// Connect to the database

$servername = "localhost";

$username = "root";

$password = "";

$dbname = "crimetrackdb";


// Create connection

$conn = new mysqli($servername, $username, $password, $dbname);


// Check connection

if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}


// Get the district from URL

$district = htmlspecialchars($_GET['district'] ?? '');


// Fetch cases and their officer assignments for the given district

$sql = "SELECT c.*, ca.officer_id

        FROM cases c

        LEFT JOIN case_assignments ca ON c.CaseID = ca.case_id

        WHERE c.district = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $district);

$stmt->execute();

$result = $stmt->get_result();


// Handle form submission for updating case details

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_case_id'])) {

    $case_id = $_POST['update_case_id'];

    $crime_type = $_POST['crimetype'];

    $status = $_POST['status'];

    $description = $_POST['description']; // Get description from the form


    // Update the case details

    $update_case_sql = "UPDATE cases SET CrimeType = ?, status = ?, description = ? WHERE CaseID = ?";

    $update_stmt = $conn->prepare($update_case_sql);

    $update_stmt->bind_param("sssi", $crime_type, $status, $description, $case_id);


    if ($update_stmt->execute()) {

        echo "<p>Case updated successfully!</p>";

        header("Location: section_head.php?district=" . urlencode($district));

    } else {

      header("Location: section_head.php?district=" . urlencode($district));

        echo "<p>Error updating case: " . $conn->error . "</p>";

    }

}


// Handle officer assignment form submission

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['case_id'], $_POST['officer_id'])) {

    $case_id = $_POST['case_id'];

    $officer_id = $_POST['officer_id'];


    // Insert or update the assignment

    $assign_sql = "INSERT INTO case_assignments (case_id, officer_id)

                   VALUES (?, ?)

                   ON DUPLICATE KEY UPDATE officer_id = ?";

    $assign_stmt = $conn->prepare($assign_sql);

    $assign_stmt->bind_param("iii", $case_id, $officer_id, $officer_id);


    if ($assign_stmt->execute()) {

        echo "Officer assigned successfully!";

        header("Location: section_head.php?district=" . urlencode($district));

    } else {

      header("Location: section_head.php?district=" . urlencode($district));

        echo "Error: " . $conn->error;

    }

}


// Direct query without prepared statements for officers

$officers_sql = "SELECT officer_id, Name, rank FROM officers WHERE district = '$district'";

$officers_result = $conn->query($officers_sql);


// Check if the query was successful

if ($officers_result === false) {

    echo "Error executing query: " . $conn->error;

}


?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Station Head Dashboard</title>

    <link rel="stylesheet" href="section_head.css">

</head>

<body>

<div class="container">

    <div class="sidebar">

        <ul>

            <li><a href="">Dashboard</a></li>

            <li><a href="">Assign Cases</a></li>

            <li><a href="">Manage Officers</a></li>

            <li><a href="">Progress Tracker</a></li>

        </ul>

    </div>

    <div class="main-panel">

        <h1>Station Head Dashboard</h1>

        <div class="cases-assigned">

            <h2>Assigned Cases</h2>

            <div class="cases-container">

                <?php

                if ($result->num_rows > 0) {

                    echo '<table class="cases-table">';

                    echo '<thead>';

                    echo '<tr>';

                    echo '<th>Case ID</th>';

                    echo '<th>Crime Type</th>';

                    echo '<th>Description</th>';

                    echo '<th>Status</th>';

                    echo '<th>Actions</th>';

                    echo '</tr>';

                    echo '</thead>';

                    echo '<tbody>';

                    while ($row = $result->fetch_assoc()) {

                        echo '<tr>';

                        echo '<td>' . $row['CaseID'] . '</td>';

                        echo '<td>' . $row['CrimeType'] . '</td>';

                        echo '<td>' . $row['description'] . '</td>';

                        echo '<td>' . $row['status'] . '</td>';

                        echo '<td>';

                        if (empty($row['officer_id'])) {

                            echo '<a href="?district=' . urlencode($district) . '&assign_officer=true&case_id=' . $row['CaseID'] . '">Assign Officer</a>';

                        } else {

                            echo 'Officer Assigned';

                        }

                        echo '<a href="?district=' . urlencode($district) . '&edit_case_id=' . $row['CaseID'] . '">Update</a>';

                        echo '</td>';

                        echo '</tr>';

                    }

                    echo '</tbody>';

                    echo '</table>';

                } else {

                    echo '<p class="no-cases-message">No cases found for this district.</p>';

                }

                ?>

            </div>

        </div>


        <?php if (isset($_GET['assign_officer'])): ?>

            <h2>Assign Officer</h2>

            <form method="POST">

                <input type="hidden" name="district" value="<?php echo htmlspecialchars($district); ?>">

                <input type="hidden" name="case_id" value="<?php echo $_GET['case_id']; ?>">

                <label for="officer_id">Select Officer:</label>

                <select id="officer_id" name="officer_id" required>

                    <?php while ($officer = $officers_result->fetch_assoc()): ?>

                        <option value="<?php echo $officer['officer_id']; ?>">

                            <?php echo $officer['Name'] . " - " . $officer['rank']; ?>

                        </option>

                    <?php endwhile; ?>

                </select>

                <button type="submit">Assign</button>

            </form>

        <?php endif; ?>


        <?php if (isset($_GET['edit_case_id'])): ?>

            <h2>Update Case</h2>

            <?php

            // Fetch case details for the given case ID

            $case_id = $_GET['edit_case_id'];

            $case_sql = "SELECT * FROM cases WHERE CaseID = ?";

            $case_stmt = $conn->prepare($case_sql);

            $case_stmt->bind_param("i", $case_id);

            $case_stmt->execute();

            $case_result = $case_stmt->get_result();

            $case_row = $case_result->fetch_assoc();

            ?>

            <form method="POST">

                <input type="hidden" name="district" value="<?php echo htmlspecialchars($district); ?>">

                <input type="hidden" name="update_case_id" value="<?php echo $case_id; ?>">

                <label for="crimetype">Crime Type:</label>

                <input type="text" id="crimetype" name="crimetype" value="<?php echo $case_row['CrimeType']; ?>" required><br><br>

                <label for="description">Description:</label>

                <textarea id="description" name="description" required><?php echo $case_row['description']; ?></textarea><br><br>

                <label for="status">Status:</label>

                <select id="status" name="status" required>

                    <option value="Open" <?php if ($case_row['status'] === 'Open') echo 'selected'; ?>>Open</option>

                    <option value="In Progress" <?php if ($case_row['status'] === 'In Progress') echo 'selected'; ?>>In Progress</option>

                    <option value="Closed" <?php if ($case_row['status'] === 'Closed') echo 'selected'; ?>>Closed</option>

                </select><br><br>

                <button type="submit">Update</button>

            </form>





           </div>
</div>
        <?php endif; ?>

</div>

</body>

</html> 