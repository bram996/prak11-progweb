<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="text-align: center; margin-top: 20px; font-weight: bold; font-family: sans-serif;">
        Nama: Abraham Christopher <br>
        NRP: 2473023
    </div>

<div class="card">
    <h2>Data Siswa</h2>
    
    <a href="tambah.php" class="btn btn-green" style="margin-bottom: 15px;">Tambah Data</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM siswa");

        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?php echo $data['id']; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['kelas']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-blue action-btn">Edit</a>
                    <a href="hapus.php?id=<?php echo $data['id']; ?>" class="btn btn-red action-btn" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>

    </table>
</div>

</body>
</html>