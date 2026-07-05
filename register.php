<?php
require "fungsi.php";

if(isset($_POST["submit"])){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO user (username, password) VALUES ('$username', '$password_hashed')";
    
    mysqli_query($conn, $query);

    echo "<script>
            alert('Registrasi akun berhasil! Silakan login.');
            window.location.href = 'index.php';
          </script>";
    exit;
}
?>

<?php require "header.php"; ?>

<div style="margin: 20px auto; width: 50%; background-color: #f2f2f2; padding: 20px; border-radius: 8px;">
    <h2>Register User</h2>
    <hr>
    
    <form action="" method="post">
        <table cellpadding="5">
            <tr>
                <td><label>Username</label></td>
                <td>:</td>
                <td><input type="text" name="username" required style="width: 100%;"></td>
            </tr>
            <tr>
                <td><label>Password</label></td>
                <td>:</td>
                <td><input type="password" name="password" required style="width: 100%;"></td>
            </tr>
            <tr>
                <td colspan="3">
                    <button type="submit" name="submit" style="padding: 5px 15px; margin-top: 10px; cursor: pointer; background-color: #4CAF50; color: white; border: none; border-radius: 4px;">Daftar Akun</button>
                </td>
            </tr>
        </table>
    </form>
</div>

<?php require "footer.php"; ?>