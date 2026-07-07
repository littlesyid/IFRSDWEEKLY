<?php
session_start();
require "fungsi.php";

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row["password"])) {
            
            $_SESSION["login"] = true;
            
            header("Location: mahasiswa.php");
            exit;
        }
    }

    echo "<script>
            alert('Username atau Password salah!');
            window.location.href = 'login.php';
          </script>";
}
?>