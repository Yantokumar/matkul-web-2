<?php
session_start();
$idsession_id = session_id();
session_destroy();
$count++;
?>

<html>
    <head>
        <title>demo session 2</title>
    </head>
    <body>
        <h1>demo session - destroy</h1>
        <?php
        echo "<br>Id session : $idsession_id";
        echo "<br>Anda telah mengunjungi halaman ini sebanyak $count kali.";
         ?>
    </body>
</html>