<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="text-align: center; margin-top: 20px; font-weight: bold; font-family: sans-serif;">
        Nama: Abraham Christopher <br>
        NRP: 2473023
    </div>

<div class="card">
    <h2>Edit Data Siswa</h2>

    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
        
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
        </div>

        <div class="form-group">
            <label>Kelas:</label>
            <input type="text" name="kelas" value="<?php echo $data['kelas']; ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-green">Update</button>
            <a href="data.php" class="btn btn-blue" style="text-align: center;">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>