<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="text-align: center; margin-top: 20px; font-weight: bold; font-family: sans-serif;">
        Nama: Abraham Christopher <br>
        NRP: 2473023
    </div>

<div class="card">
    <h2>Tambah Data Siswa</h2>

    <form action="simpan.php" method="POST">
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Kelas:</label>
            <input type="text" name="kelas" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-green">Simpan</button>
            <a href="data.php" class="btn btn-blue" style="text-align: center;">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>