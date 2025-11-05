<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Crime Management System</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <!-- Dashboard Page -->
    <?php 
        // Sanitize the district parameter
        $district = htmlspecialchars($_GET['district'] ?? '', ENT_QUOTES, 'UTF-8');
    ?>
    <div class="dashboard-container page" id="dashboardPage">
        <header>
            <nav>
                <a href="#" data-page="homePage">Home</a>
            </nav>
        </header>
        <main>
            <h2>Welcome to the Dashboard</h2>
            <p>Select an option from the menu below:</p>
            <ul class="dashboard-options">
                <!-- Add Crime Report -->
                <li>
                    <button onclick="location.href='report.html?district=<?php echo $district; ?>'">
                        Add Crime Report
                    </button>
                </li>
                <!-- Edit Crime Report -->
                <li>
                    <button onclick="location.href='edit_report.html?district=<?php echo $district; ?>'">
                        Edit Crime Report
                    </button>
                </li>
                <!-- Delete Crime Report -->
                <li>
                    <button onclick="location.href='delete_report.html?district=<?php echo $district; ?>'">
                        Delete Crime Report
                    </button>
                    <br><br>
                    <button style="background-color: red;" onclick="location.href='index.html'">
                        Back to home
                    </button>
                </li>
            </ul>
        </main>
        <footer>
            &copy; 2024 Crime Management System
        </footer>
    </div>
    <script src="script.js"></script>
</body>
</html>
