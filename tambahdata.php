<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
?>

<?php
require "fungsi.php";

if(isset($_POST["submit"])){
    $nama = $_POST["nama"];
    $nim = $_POST["nim"];
    $jurusan = $_POST["jurusan"];
    $email = $_POST["email"];
    $no_hp = $_POST["no_hp"];
    $foto = $_POST["foto"];

    $query = "INSERT INTO mahasiswa (nama, nim, jurusan, email, no_hp, foto) 
              VALUES ('$nama', '$nim', '$jurusan', '$email', '$no_hp', '$foto')";
    

    mysqli_query($conn, $query);

    header("Location: mahasiswa.php");
    exit;
}
?>

<?php require "header.php"; ?>

<h2>Tambah Data Mahasiswa</h2>
<form action="" method="post" style="background-color: #f2f2f2; padding: 20px; border-radius: 8px; width: 50%;">
    <table cellpadding="5">
        <tr>
            <td><label for="nama">Nama</label></td>
            <td>:</td>
            <td><input type="text" id="nama" name="nama" required style="width: 100%;"/></td>
        </tr>
        <tr>
            <td><label for="nim">NIM</label></td>
            <td>:</td>
            <td><input type="number" id="nim" name="nim" required style="width: 100%;"/></td>
        </tr>
        <tr>
            <td><label for="jurusan">Jurusan</label></td>
            <td>:</td>
            <td><input type="text" id="jurusan" name="jurusan" required style="width: 100%;"/></td>
        </tr>
        <tr>
            <td><label for="email">Email</label></td>
            <td>:</td>
            <td><input type="email" id="email" name="email" required style="width: 100%;"/></td>
        </tr>
        <tr>
            <td><label for="no_hp">No HP</label></td>
            <td>:</td>
            <td><input type="number" id="nohp" name="no_hp" required style="width: 100%;"/></td>
        </tr>
        <tr>
            <td><label for="foto">Nama File Foto</label></td>
            <td>:</td>
            <td><input type="text" id="foto" name="foto" placeholder="contoh.jpg" required style="width: 100%;"/></td>
        </tr>
        <tr>
            <td colspan="3"><button type="submit" name="submit" style="padding: 5px 15px; margin-top: 10px; cursor: pointer;">Tambah Data</button></td>
        </tr>
    </table>
</form>

<?php require "footer.php"; ?>