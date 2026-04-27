<?php
session_start();
?>
<html>
    <body>
        <h2>anda memasuki halaman ke 2</h2>
        <?php
        echo "nama anda adalah : " . $_SESSION["nama"]."<BR>";
        echo "<br>umur anda adalah : " . $_SESSION["umur"]."<BR>";
        echo "<br>email anda adalah : " . $_SESSION["email"]."<BR>";
         ?>
         <a href="formulir.php"> klik disini untuk kembali ke halaman formulir</a>
         <?php
            session_destroy();
            ?>
    </body>
</html>