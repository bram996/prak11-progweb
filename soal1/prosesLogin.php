<!DOCTYPE html>
<html>
<head>
    <title>Proses Login</title>
</head>
<body>
    <div style="text-align: center; margin-bottom: 20px; font-weight: bold; font-family: sans-serif;">
        Nama: Abraham Christopher <br>
        NRP: 2473023
    </div>

<?php
$username = $_POST['username'];
$password = $_POST['password'];


$users = array(
    "admin" => "admin"
);


if (isset($users[$username]) && $users[$username] == $password) {
    echo "<h1>Login berhasil!</h1>";
    echo "<h1>Selamat datang, <span style='color:blue;'>$username.</span></h1>";
    echo "<a href='index.html'>kembali ke halaman login</a>";
} else {
    echo "<h1 style='color:red;'>Username : " . htmlspecialchars($username) . " Tidak Terdaftar!</h1>";
    echo "<h2><a href='index.html'>kembali ke halaman login</a></h2>";
}
?>

</body>
</html>