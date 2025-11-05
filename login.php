<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Animated Login Form</title>
    <link rel="stylesheet" href="login.css">
  </head>
  <body>

  <?php
    // Retrieve the 'role' and 'error' from the URL, if available
    $role = htmlspecialchars($_GET['role'] ?? ''); // Default to empty if not set
    $error = htmlspecialchars($_GET['error'] ?? ''); // Default to empty if not set

    // Define the error message
    $errorMessage = '';
    if ($error === 'invalid_credentials') {
        $errorMessage = 'Invalid CNIC or  password Please try again.';
    } elseif ($error === 'missing_credentials') {
        $errorMessage = 'Please provide all required fields.';
    } elseif ($error === 'connection_failed') {
        $errorMessage = 'Database connection failed. Please try again later.';
    }
  ?>

  <!-- Display error message if available -->
  <?php if (!empty($errorMessage)): ?>
    <div class="error-message" style="color: red; text-align: center; margin-bottom: 20px;">
      <?php echo $errorMessage; ?>
    </div>
  <?php endif; ?>

  <form class="box" action="connection.php" method="post">
    <h1>Login</h1>
    <input type="text" name="cnic" placeholder="Officer CNIC" required>
    <input type="password" name="pass" placeholder="Password" required>
    <!-- Hidden field to pass the role -->
    <input type="hidden" name="role" value="<?php echo $role; ?>">
    <input type="submit" value="Login">
  </form>

  </body>
</html>
