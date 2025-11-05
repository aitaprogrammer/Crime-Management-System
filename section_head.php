<?php
// Get the district from the URL
$district = htmlspecialchars($_GET['district'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Section Head Dashboard</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #141e30, #243b55);
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Container */
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.08);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            width: 90%;
            max-width: 600px;
        }

        /* Header */
        header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #f4e04d;
            text-shadow: 0 4px 6px rgba(0, 0, 0, 0.6);
        }

        header p {
            font-size: 1.1rem;
            font-weight: 300;
            color: #e0e0e0;
            margin-bottom: 20px;
        }

        /* Links Section */
        .links {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .link-button {
            display: inline-block;
            padding: 12px 25px;
            background: #1e88e5;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .link-button:hover {
            background: #1565c0;
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.5);
        }

        .link-button:active {
            transform: scale(0.98);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            header h1 {
                font-size: 2rem;
            }

            .link-button {
                font-size: 0.9rem;
                padding: 10px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Section Head Dashboard</h1>
            <p>District: <?php echo $district ? ucfirst($district) : "N/A"; ?></p>
        </header>
        <div class="links">
            <a href="section_head_caseassign.php?district=<?php echo urlencode($district); ?>" class="link-button">Case Assignments</a>
            <a href="section_head_officerinfo.php?district=<?php echo urlencode($district); ?>" class="link-button">Officer Information</a>
            <a href="index.html" class="link-button" style="background: #e53935;">Return to Dashboard</a>
        </div>
    </div>
</body>
</html>
