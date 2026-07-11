<?php
require "fungsi.php";

if(isset($_POST["register"])) {
    
    if(register($_POST) > 0) {
        echo "<script>
                alert('User Baru Berhasil Dibuat!');
                window.location.href = 'login.php'; 
              </script>";
        exit;
    } else {
        echo mysqli_error($conn);
    }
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
                    <button type="submit" name="register" style="padding: 5px 15px; margin-top: 10px; cursor: pointer; background-color: #4CAF50; color: white; border: none; border-radius: 4px;">Daftar Akun</button>
                </td>
            </tr>
        </table>
    </form>
</div>

<?php require "footer.php"; ?>