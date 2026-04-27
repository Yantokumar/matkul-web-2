<?php
session_start();
$nama = $_POST["nama"] ?? '';
$umur = $_POST["umur"] ?? '';
$email = $_POST["email"] ?? '';

$_SESSION["nama"] = $nama;
$_SESSION["umur"] = $umur;
$_SESSION["email"] = $email;
?>
<html>
<body>
    <h1>Hallo <?php echo $nama; ?></h1>
    <h2>Selamat datang di situs kami</h2>
    <p>Umur anda adalah <?php echo $umur; ?> tahun</p>
    <p>Email anda adalah <?php echo $email; ?></p>
    <br>
    <a href="next.php">Klik di sini untuk melihat data yang anda masukkan</a>
</body>
</html>