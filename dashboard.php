
<?php
session_start();

// Redirect users who aren't logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Dashboard</h1>

    <h2>Welcome, <?php echo $username; ?>!</h2>

    <p>You have successfully logged in.</p>

    <a href="logout.php">Logout</a>
</body>
</html>
