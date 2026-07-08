<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
?>

<?php
require "fungsi.php";

$qmhs = "SELECT * FROM mahasiswa";
$mahasiswas = tampildata($qmhs);
?>

<?php require "header.php"; ?>

<h2>Data Mahasiswa</h2>
<a href="tambahdata.php">
    <button style="padding: 5px 15px; margin-bottom: 10px; cursor: pointer;">Tambah data</button>
</a>

<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: center;">
    <tr style="background-color: #c78080;">
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    <?php
    $i = 1;
    foreach ($mahasiswas as $mhs) {
        echo "<tr>";
        echo "<td>" . $i++ . "</td>";
        echo "<td>" . $mhs["nama"] . "</td>";
        echo "<td>" . $mhs["nim"] . "</td>";
        echo "<td>" . $mhs["jurusan"] . "</td>";
        echo "<td>" . $mhs["email"] . "</td>";
        echo "<td>" . $mhs["no_hp"] . "</td>";
        echo "<td><img src='asset/img/" . $mhs["foto"] . "' alt='Foto' width='60px' style='border-radius:5px;'/></td>";
        echo "<td>
                <a href='editdata.php?id=" . $mhs["id"] . "'><button>Edit</button></a> |
                <a href='hapusdata.php?id=" . $mhs["id"] . "' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\"><button>Hapus</button></a>
              </td>";
        echo "</tr>";
    }
    ?>
</table>

<?php require "footer.php"; ?>