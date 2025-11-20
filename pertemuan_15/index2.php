//1-function-3.php

<?php 

function checkNilai(int $nilai): string {
    if ($nilai >= 95) {
        return "Nilai Kamu A+";
    } elseif ($nilai >= 80) {
        return "Nilai Kamu B";
    } elseif ($nilai >= 70) {
        return "Nilai Kamu C";
    } else {
        return "Nilai Kamu D";
    }
}

// pemanggilan fungsi di luar
$hasil = checkNilai(85);
echo $hasil;