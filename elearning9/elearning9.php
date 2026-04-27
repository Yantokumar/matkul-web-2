<?php
session_start();
if (!isset($_SESSION["count"])) {
    $_SESSION["count"] = 0;
}
$_SESSION["count"]++;
$count = $_SESSION["count"];
?>
<html>
    <head>
        <title>demo session 1</title>
    </head>
    <body>
        <h1>demo session 1</h1>
        <?php
        echo "Anda telah mengunjungi halaman ini sebanyak $count kali."; 
         ?>
    </body>
</html>