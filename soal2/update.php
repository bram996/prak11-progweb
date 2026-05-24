<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];

$query = mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', kelas='$kelas' WHERE id='$id'");

if ($query) {
    header("Location: data.php");
} else {
    echo "Data gagal diupdate: " . mysqli_error($koneksi);
}
?>