<!-- Koneksi Database -->
<?php
$conn = mysqli_connect('localhost', 'root', '', 'IFRSDWEEKLY');

function tampildata($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function register($data) {
    global $conn;
    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password1"]);
    $password_confirm = mysqli_real_escape_string($conn, $data["password2"]);

    if ($password !== $password_confirm) {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        return false;
    }

    $cek_user = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_fetch_assoc($cek_user)) {
        echo "<script>alert('Username sudah terdaftar, gunakan yang lain!');</script>";
        return false;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password_hash')");

    return mysqli_affected_rows($conn);
}

?>