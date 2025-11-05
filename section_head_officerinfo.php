<?php
// Database connection details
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

// Fetch officers from the given district
$officers_sql = "SELECT officer_id, Name, rank, contact, cases, super_off_id, passwordd, district FROM officers WHERE district = ?";
$stmt = $conn->prepare($officers_sql);
$stmt->bind_param("s", $district);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officer Information</title>
    <link rel="stylesheet" href="officer_info.css">
</head>
<style>
    /* General Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #4caf50, #8bc34a);
    color: #fff;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    text-align: center;
}

/* Header */
header {
    margin-bottom: 30px;
}

header h1 {
    font-size: 2.5em;
    margin-bottom: 10px;
}

header p {
    font-size: 1.2em;
    font-weight: bold;
}

/* Table Styles */
.officers-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    background-color: #fff;
    color: #333;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.officers-table thead {
    background-color: #4caf50;
    color: #fff;
}

.officers-table th, .officers-table td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd;
}

.officers-table tr:hover {
    background-color: #f1f1f1;
}

/* Return Button */
.return-button {
    display: inline-block;
    padding: 10px 20px;
    background: #ff5722;
    color: #fff;
    font-size: 1.2em;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
    transition: background 0.3s ease;
}

.return-button:hover {
    background: #ff7043;
}

</style>
<body>
    <div class="container">
        <header>
            <h1>Officer Information</h1>
            <p>District: <?php echo $district ? ucfirst($district) : "N/A"; ?></p>
        </header>
        <main>
            <h2>Officers</h2>
            <table class="officers-table">
                <thead>
                    <tr>
                        <th>Officer ID</th>
                        <th>Name</th>
                        <th>Rank</th>
                        <th>Contact</th>
                        <th>Cases Handled</th>
                        <th>Supervisor ID</th>
                        <th>Password</th>
                        <th>District</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($officer = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $officer['officer_id'] . '</td>';
                            echo '<td>' . $officer['Name'] . '</td>';
                            echo '<td>' . $officer['rank'] . '</td>';
                            echo '<td>' . $officer['contact'] . '</td>';
                            echo '<td>' . $officer['cases'] . '</td>';
                            echo '<td>' . $officer['super_off_id'] . '</td>';
                            echo '<td>' . $officer['passwordd'] . '</td>';
                            echo '<td>' . $officer['district'] . '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="8">No officers found for this district.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
            <a href="section_head.php?district=<?php echo urlencode($district); ?>" class="return-button">Return to Dashboard</a>
        </main>
    </div>
</body>
</html>
