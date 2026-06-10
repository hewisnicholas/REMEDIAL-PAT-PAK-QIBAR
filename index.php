<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';
?>

<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Beasiswa</title>
</head>
<body>

<h2>DATA BEASISWA</h2>

<a href="tambah.php">Tambah Data</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Beasiswa</th>
        <th>Penyelenggara</th>
        <th>Kuota</th>
        <th>Tenggat Waktu</th>
        <th>Aksi</th>
    </tr>

<?php

$no = 1;
$data = mysqli_query($koneksi,"SELECT * FROM beasiswa");

while($d = mysqli_fetch_array($data)){
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama_beasiswa']; ?></td>
    <td><?= $d['penyelenggara']; ?></td>
    <td><?= $d['kuota']; ?></td>
    <td><?= $d['tenggat_waktu']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id']; ?>">Edit</a>
        |
        <a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>