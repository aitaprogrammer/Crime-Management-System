<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crimetrackdb";

// Create a connection to the MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    header("Location: login.php?error=connection_failed");
    exit;
}

// Check if officer CNIC, password, and role are provided in the request
if (!empty($_POST['cnic']) && !empty($_POST['pass']) && !empty($_POST['role'])) {
    // Sanitize input
    $cnic = $conn->real_escape_string($_POST['cnic']);
    $pass = $conn->real_escape_string($_POST['pass']);
    $role = $conn->real_escape_string($_POST['role']);

    // Correct SQL query with backticks
    $query = "SELECT `officer_id`, `district` FROM `officers` WHERE `Officer cnic` = ? AND `passwordd` = ? AND `rank` = ?";

    // Prepare the statement
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sss", $cnic, $pass, $role);

    // Execute the statement
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    // Fetch the result
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch officer_id and district
        $row = $result->fetch_assoc();
        $officer_id = $row['officer_id'];
        $district = $row['district'];

        // Redirect based on the role
        switch (strtolower($role)) {
            case 'senior officer':
                header("Location: admin.html?district=" . urlencode($district));
                break;
            case 'station head':
                header("Location: section_head.php?district=" . urlencode($district));
                break;
            case 'officer':
                header("Location: officer.php?district=" . urlencode($district) . "&officer_id=" . urlencode($officer_id));
                break;
            case 'reporter':
                header("Location: dashboard.php?district=" . urlencode($district));
                break;
            default:
                header("Location: login.php?error=unknown_role");
                break;
        }
        exit;
    } else {
        // Invalid credentials
        header("Location: login.php?error=invalid_credentials");
        exit;
    }
} else {
    // Missing credentials
    header("Location: login.php?error=missing_credentials");
    exit;
}

// Close the connection
$conn->close();
?>
