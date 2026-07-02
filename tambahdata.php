<?php
require "fungsi.php";

if(isset($_POST["submit"])){
    $nama = $_POST["nama"];
    $nim = $_POST["nim"];
    $jurusan = $_POST["jurusan"];
    $email = $_POST["email"];
    $no_hp = $_POST["no_hp"];
    $foto = $_POST["foto"];
    $query = "INSERT INTO mahasiswa (nama, nim, jurusan, email, no_hp, foto) VALUES 
    ('$nama', '$nim', '$jurusan', '$email', '$no_hp', '$foto')";
    mysqli_query($conn, $query);
}

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Tambah Data</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <h2>Tambah Data Mahasiswa</h2>
        <form action="" method="post">
            <table cellpadding="3">
                <tr>
                    <td><label for="nama">Nama</label></td>
                    <td>:</td>
                    <td><input type="text" id="nama" name="nama" required/></td>
                </tr>
                  <tr>
                    <td><label for="nim">NIM</label></td>
                    <td>:</td>
                    <td><input type="number" id="nim" name="nim" required/></td>
                </tr>
                 <tr>
                    <td><label for="jurusan">Jurusan</label></td>
                    <td>:</td>
                    <td><input type="text" id="jurusan" name="jurusan" required/></td>
                </tr>
                 <tr>
                    <td><label for="email">Email</label></td>
                    <td>:</td>
                    <td><input type="email" id="email" name="email" required/></td>
                </tr>
                 <tr>
                    <td><label for="no_hp">No HP</label></td>
                    <td>:</td>
                    <td><input type="number" id="nohp" name="no_hp" required/></td>
                </tr>
                    <tr>
                        <td><label for="foto">Foto</label></td>
                        <td>:</td>
                        <td><input type="text" id="foto" name="foto" required/></td>
                    </tr>
                <tr>
                    <td colspan="3"><button type="submit" name="submit">Tambah</button></td>
                </tr>
            </table>
        </form>
        <br>
        <hr>
        <!-- <table cellpadding="3">
            <tr>
                <td><label for="nama">Nama</label></td>
                <td>:</td>
                <td><input type="text" id="nama" name="nama"/></td>
            </tr>
            <tr>
                <td><label for="NIM">NIM</label></td>
                <td>:</td>
                <td><input type="number" id="NIM" name="NIM"/></td>
            </tr>
            <tr>
                <td><label for="Pass">Password</label></td>
                <td>:</td>
                <td><input type="password" id="Pass" name="Pass"/></td>
            </tr>
            <tr>
                <td><label for="Email">Email</label></td>
                <td>:</td>
                <td><input type="email" id="Email" name="Email"/></td>
            </tr>
            <tr>
                <td><label for="NoHP">No HP</label></td>
                <td>:</td>
                <td><input type="tel" id="NoHP" name="NoHP"/></td>
            </tr>
            <tr>
                <td><label for="Website_Pribadi">Website Pribadi</label></td>
                <td>:</td>
                <td><input type="url" id="Website_Pribadi" name="Website_Pribadi"/></td>
            </tr>
            <tr>
                <td><label for="Tanggal_Lahir">Tanggal Lahir</label></td>
                <td>:</td>
                <td><input type="date" id="Tanggal_Lahir" name="Tanggal_Lahir"/></td>
            </tr>
            <tr>
                <td><label for="Warna_Favorit">Warna Favorit</label></td>
                <td>:</td>
                <td><input type="color" id="Warna_Favorit" name="Warna_Favorit"/></td>
            </tr>
            <tr>
                <td><label for="Tingkat_Kepuasan">Tingkat Kepuasan</label></td>
                <td>:</td>
                <td><input type="range" id="Tingkat_Kepuasan" name="Tingkat_Kepuasan" min="0" max="10"/></td>
            </tr>
            <tr>
                <td><label for="Jenis_Kelamin">Jenis Kelamin</label></td>
                <td>:</td>
                <td>
                    <input type="radio" id="Laki-Laki" name="Jenis_Kelamin" value="Laki-Laki">
                    <label for="Laki-Laki">Laki-Laki</label>
                    <input type="radio" id="Perempuan" name="Jenis_Kelamin" value="Perempuan">
                    <label for="Perempuan">Perempuan</label>
                </td>
            </tr>
            <tr>
                <td><label for="Hobi">Hobi</label></td>
                <td>:</td>
                <td>
                    <input type="checkbox" id="Membaca" name="Hobi" value="Membaca">
                    <label for="Membaca">Membaca</label>
                    <input type="checkbox" id="Olahraga" name="Hobi" value="Olahraga">
                    <label for="Olahraga">Olahraga</label>
                    <input type="checkbox" id="Musik" name="Hobi" value="Musik">
                    <label for="Musik">Musik</label>
                </td>
            </tr>
            <tr>
                <td><label for="Upload_Foto">Upload Foto</label></td>
                <td>:</td>
                <td><input type="file" id="Upload_Foto" name="Upload_Foto"/></td>
            </tr>
            <tr>
                <td><label for="Alamat">Alamat</label></td>
                <td>:</td>
                <td><textarea id="Alamat" name="Alamat"></textarea></td>
            </tr>
            <tr>
                <td><label for="Jurusan">Jurusan</label></td>
                <td>:</td>
                <td><select id="Jurusan" name="Jurusan">
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                </select></td>
            </tr>
            <tr>
                <td colspan="3"><button type="submit" name="submit">Tambah</button></td>
        </table> -->
    </body>
</html>