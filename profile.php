<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$email_session = $_SESSION['email'];
$sql = "SELECT * FROM users WHERE email='$email_session'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($email != $email_session) {
        $check_email = "SELECT * FROM users WHERE email='$email'";
        $check_result = mysqli_query($conn, $check_email);
        if ($check_result->num_rows > 0) {
            echo "<script>alert('Email already exists!')</script>";
        } else {
            update_user($conn, $username, $email, $new_password, $confirm_password, $email_session);
        }
    } else {
        update_user($conn, $username, $email, $new_password, $confirm_password, $email_session);
    }
}

function update_user($conn, $username, $email, $new_password, $confirm_password, $email_session) {
    if (!empty($new_password)) {
        if ($new_password == $confirm_password) {
            $password = md5($new_password);
            $sql = "UPDATE users SET username='$username', email='$email', password='$password' WHERE email='$email_session'";
        } else {
            echo "<script>alert('Password Not Matched.')</script>";
            return;
        }
    } else {
        $sql = "UPDATE users SET username='$username', email='$email' WHERE email='$email_session'";
    }

    $result = mysqli_query($conn, $sql);
    if ($result) {
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('Something went wrong.')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-actions {
            display: flex;
            gap: 10px;
            margin-top: 1rem;
        }
        .btn-secondary {
            background: #718096;
            text-decoration: none;
            text-align: center;
            display: block;
        }
        .btn-secondary:hover {
            background: #4a5568;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update Profile</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" value="<?php echo $row['username']; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password (leave blank to keep current)</label>
                <input type="password" name="new_password">
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" name="confirm_password">
            </div>
            <button name="update" class="btn">Update Profile</button>
            <div class="profile-actions">
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </form>
    </div>
</body>
</html>
