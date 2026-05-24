<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM siswa WHERE id='$id'");

if ($query) {
    header("Location: data.php");
} else {
    echo "Data gagal dihapus: " . mysqli_error($koneksi);
}
?>