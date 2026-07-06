<?php require "header.php"; ?>

<div style="width: 35%; margin: 40px auto; background-color: #f2f2f2; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 20px;">Login Sistem</h2>
    <form action="proses_login.php" method="post">
        <table cellpadding="8" width="100%">
            <tr>
                <td><label for="username">Username</label></td>
            </tr>
            <tr>
                <td><input type="text" name="username" id="username" required style="width: 100%; padding: 8px;"></td>
            </tr>
            <tr>
                <td><label for="password">Password</label></td>
            </tr>
            <tr>
                <td><input type="password" name="password" id="password" required style="width: 100%; padding: 8px;"></td>
            </tr>
            <tr>
                <td style="text-align: center; padding-top: 15px;">
                    <button type="submit" name="login" style="padding: 10px 30px; background-color: #4CAF50; color: white; border: none; font-weight: bold; cursor: pointer; border-radius: 4px; width: 100%;">Masuk</button>
                </td>
            </tr>
        </table>
    </form>
    <p style="text-align: center; margin-top: 15px; font-size: 14px;">
        Belum punya akun? <a href="register.php" style="color: #c78080;">Daftar di sini</a>
    </p>
</div>

<?php require "footer.php"; ?>