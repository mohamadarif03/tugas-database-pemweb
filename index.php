<?php
include 'config.php';

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container dashboard-container" style="max-width: 900px;">
        <h2>Daftar Semua User</h2>
        <p>Berikut adalah seluruh data user yang terdaftar di sistem.</p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Tanggal Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

                        foreach ($rows as $row) {
                            $date = date("d M Y, H:i", strtotime($row['created_at']));
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . $date . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center; color: #a0aec0;'>Belum ada user yang terdaftar.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div style="display: flex; gap: 10px; justify-content: center;">
            <a href="login.php" class="btn-logout" style="margin: 0; padding: 0;"><button>Ke Halaman Login</button></a>
            <a href="register.php" class="btn-logout" style="margin: 0; padding: 0;"><button style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);">Register User Baru</button></a>
        </div>
    </div>
</body>

</html>