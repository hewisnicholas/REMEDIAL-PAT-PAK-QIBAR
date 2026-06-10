<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Beasiswa</title>
</head>
<body>

<h2>Tambah Data Beasiswa</h2>

<form action="simpan.php" method="POST">

<table>
<tr>
    <td>Nama Beasiswa</td>
    <td>
        <input type="text" name="nama_beasiswa" required>
    </td>
</tr>

<tr>
    <td>Penyelenggara</td>
    <td>
        <input type="text" name="penyelenggara" required>
    </td>
</tr>

<tr>
    <td>Kuota</td>
    <td>
        <input type="number" name="kuota" required>
    </td>
</tr>

<tr>
    <td>Tenggat Waktu</td>
    <td>
        <input type="date" name="tenggat_waktu" required>
    </td>
</tr>

<tr>
    <td></td>
    <td>
        <button type="submit">Simpan</button>
    </td>
</tr>

</table>

</form>

<br>

<a href="index.php">Kembali</a>

</body>
</html>