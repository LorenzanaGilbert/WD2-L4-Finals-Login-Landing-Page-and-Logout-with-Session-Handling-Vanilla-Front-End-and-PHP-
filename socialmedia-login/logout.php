<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Thank you for Using the System</h2>

    <p>Your session has ended successfully.</p>

    <a href="index.php">
        <button>Log In Again</button>
    </a>
</div>

</body>
</html>