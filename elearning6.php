<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perulangan dalam php</title>
</head>
<body>

<div>
    <h4>NAMA:Bahrudin Yusup Caruban <br>NIM:251011700092</h4>
</div>

<table border="10" cellpadding="10" cellspacing="0" align="center">
<?php
    for ($baris = 1; $baris <= 5; $baris++) {
        echo "<tr>";
        for ($kolom = 1; $kolom <= 5; $kolom++) {
            echo "<td>Baris ke$baris, Kolom ke $kolom</td>";
        }
        echo "</tr>";
    }

?>
</table>
</body>
</html>