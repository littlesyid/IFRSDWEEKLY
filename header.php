<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>INFORMATIKA 2026</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h1>INFORMATIKA 2026</h1>
    <table class="nav-table" border="1" cellspacing="0" cellpadding="3">
        <tr>
            <td><a href="index.php">Home</a></td>
            <td><a href="profile.php">Profil</a></td>
            <td><a href="contact.php">Contact</a></td>

            <?php if (isset($_SESSION["login"])) : ?>
                <td><a href="mahasiswa.php">Data Mahasiswa</a></td>
                <td><a href="logout.php" onclick="return confirm('Yakin ingin keluar?')">Logout</a></td>
            
            <?php else : ?>
                <td><a href="login.php">Login</a></td>
                <td><a href="register.php">Register</a></td>
            <?php endif; ?>
        </tr>
    </table>
    <br>
    <hr/>