<?php

include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM beasiswa WHERE id='$id'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Data Beasiswa</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $d['id']; ?>">

<table>

<tr>
    <td>Nama Beasiswa</td>
    <td>
        <input type="text"
        name="nama_beasiswa"
        value="<?= $d['nama_beasiswa']; ?>"
        required>
    </td>
</tr>

<tr>
    <td>Penyelenggara</td>
    <td>
        <input type="text"
        name="penyelenggara"
        value="<?= $d['penyelenggara']; ?>"
        required>
    </td>
</tr>

<tr>
    <td>Kuota</td>
    <td>
        <input type="number"
        name="kuota"
        value="<?= $d['kuota']; ?>"
        required>
    </td>
</tr>

<tr>
    <td>Tenggat Waktu</td>
    <td>
        <input type="date"
        name="tenggat_waktu"
        value="<?= $d['tenggat_waktu']; ?>"
        required>
    </td>
</tr>

<tr>
    <td></td>
    <td>
        <button type="submit">Update</button>
    </td>
</tr>

</table>

</form>

<br>

<a href="index.php">Kembali</a>

</body>
</html>