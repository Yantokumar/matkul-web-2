<?php

$usia = 20;

if ($usia >=25) {
    echo "Anda sudah dewasa<br>";
    echo "ANda di perbolehlan membuat KTP<br>";
} elseif  ($usia >= 17) {
    echo "Anda masih Remaja<br>";
    echo "Anda di perbolehkan membuat KTP<br>";
} else {
    echo "Anda belum diperbolehkan membuat KTP<br>";
}

echo "=======================================<br>";

$nilai = 120;

if ($nilai > 100) {
    echo "Nilai tidak valid<br>";

} elseif ($nilai >= 95) {
    echo "Nilai A+<br>";

} elseif ($nilai >= 90) {
    echo "Nilai A<br>";

} elseif ($nilai >= 85) {
    echo "Nilai B+<br>";

} elseif ($nilai >= 80) {
    echo "Nilai B<br>";

} elseif ($nilai >= 70) {
    echo "Nilai C<br>";

} elseif ($nilai >= 60) {
    echo "Nilai D<br>";

} else {
    echo "Nilai E<br>";
}

?>