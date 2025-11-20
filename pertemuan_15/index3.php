//2-class-manusia.php

<?php 

class Manusia {
    public string $nama;
    public int $umur;

    public function perkenalan(): void {
        echo "Halo, nama saya {$this->nama}, umur saya {$this->umur} tahun.";
    }
    public function berjalan(): void {
        echo "{$this->nama} sedang berjalan.";
    }
    public function makan(): void {
        echo "{$this->nama} sedang makan.";
    }
}
//memanggil class
$saksi = new Manusia();
$saksi->nama = "Saksi Pambayun Christi Pinundi";
$saksi->umur = 16;

//memanggil method
$saksi->perkenalan();
$saksi->berjalan();
?>