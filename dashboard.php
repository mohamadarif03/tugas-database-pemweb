<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container dashboard-container">
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
        <p>This is your dashboard. You have successfully logged in and accessed the protected page.</p>
        <div class="dashboard-actions" style="display: flex; gap: 1rem; justify-content: center; margin-top: 1rem;">
            <a href="profile.php" style="text-decoration: none; width: auto;"><button style="margin-top: 0; padding: 0.75rem 2rem;">Edit Profile</button></a>
            <a href="logout.php" class="btn-logout" style="text-decoration: none;"><button style="margin-top: 0; padding: 0.75rem 2rem; background: #e53e3e;">Logout</button></a>
        </div>
    </div>
</body>
</html>
