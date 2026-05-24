<?php
include "koneksi.php";

$nama = $_POST['nama'];
$kelas = $_POST['kelas'];

$query = mysqli_query($koneksi, "INSERT INTO siswa (nama, kelas) VALUES ('$nama', '$kelas')");

if ($query) {
    header("Location: data.php");
} else {
    echo "Data gagal disimpan: " . mysqli_error($koneksi);
}
?>