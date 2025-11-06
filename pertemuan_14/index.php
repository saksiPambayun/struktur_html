//menampilakan teks
<?php 
echo "Hello, World! This id Pertemuan 14";
?>

//Variable
<?php 
$nama = "Saksi Pambayun Christi Pinundi";
echo $nama;
?>

// Tipe Data
<?php 
$nama = "Saksi Pambayun Christi Pinundi";
echo "Nama: $nama";
$jurusan = 'Rekayasa Perangkat Lunank';
echo "Jurusan: $jurusan";
?>

//Tipe Data - Int
<?php
$umur = 16;
echo "Umur: $umur";
?>

//Tipe Data - Bool
<?php 
$siswaAktif = false;
echo "Siswa Aktif: $siswaAktif";
?>

//Tipe Data - Float
<?php
$tinggi = 160.9;
echo "Tinggi Badan: $tinggi";
?>

//Tipe Data - Array
<?php
$minumanFavoritSaya = ["Matcha", "Milk Shake", "Susu Vanilla"];
echo "Minuman Favorit Saya adalah $minumanFavoritSaya[0]";
echo "Minuman Favorit Saya adalah $minumanFavoritSaya[1]";
echo "Minuman Favorit Saya adalah $minumanFavoritSaya[2]";
?>

//If Else dan Else If
<?php
$nilai = 95;

if ($nilai >= 90) {
    echo "Nilai Kamu  A";
} elseif ($nilai >= 80) {
    echo "Nilai Kamu   B";
} elseif ($nilai >= 70) {
    echo "Nilai Kamu   C";
} else {
    echo "Nilai Kamu   D";
}
?>

//Switch Case
<?php
$hari = "Jumat";
switch ($hari) {
    case "Senin":
        echo "Hari ini adalah Senin";
        break;
    case "Selasa":
        echo "Hari ini adalah Selasa";
        break;
    case "Rabu":
        echo "Hari ini adalah Rabu";
        break;
    case "Kamis":
        echo "Hari ini adalah Kamis";
        break;
    case "Jumat":
        echo "Hari ini adalah Jumat";
        break;
    case "Sabtu":
        echo "Hari ini adalah Sabtu";
        break;
    case "Minggu":
        echo "Hari ini adalah Minggu";
        break;
    default:
        echo "Hari tidak valid";
}
?>

//variable variables ($$)
<?php
$nama = "saksi";
$$nama = "pambayun";

echo $saksi; // output: pambayun
?>

//PHP break Statement
<?php  
$i = 1;

while ($i < 6) {
  if ($i == 3) break;  
  echo $i;
  $i++;
} 
?>  

//The PHP while Loop
<?php  
$i = 1;

while ($i < 6) {
  echo $i;
  $i++;
} 
?>  

//null coalescing operator (??)
<?php
$nama = $_GET['nama'] ?? 'guest';
echo "halo $nama";
?>

//spaceship operator (<=>) 
<?php
echo 10 <=> 5;  // hasil: 1
echo 5 <=> 5;   // hasil: 0
echo 3 <=> 8;   // hasil: -1
?>