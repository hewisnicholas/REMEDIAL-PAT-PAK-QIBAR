<?php

include 'config/koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama_beasiswa'];
$penyelenggara = $_POST['penyelenggara'];
$kuota = $_POST['kuota'];
$tenggat = $_POST['tenggat_waktu'];

mysqli_query($koneksi,
"UPDATE beasiswa SET
nama_beasiswa='$nama',
penyelenggara='$penyelenggara',
kuota='$kuota',
tenggat_waktu='$tenggat'
WHERE id='$id'"
);

header("Location:index.php");

?>