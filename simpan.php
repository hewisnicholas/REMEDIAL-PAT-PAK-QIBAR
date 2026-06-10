<?php

include 'config/koneksi.php';

$nama = $_POST['nama_beasiswa'];
$penyelenggara = $_POST['penyelenggara'];
$kuota = $_POST['kuota'];
$tenggat = $_POST['tenggat_waktu'];

mysqli_query($koneksi,
"INSERT INTO beasiswa
(nama_beasiswa, penyelenggara, kuota, tenggat_waktu)
VALUES
('$nama','$penyelenggara','$kuota','$tenggat')"
);

header("Location:index.php");

?>