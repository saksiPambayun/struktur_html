//2-class-kucing.php

<?php 

class Kucing {
    public string $nama;
    public int $umur;

    public function perkenalan(): void {
        echo "Halo, saya Kucing {$this->nama}, umur saya {$this->umur} bulan.";
    }
    public function berlari(): void {
        echo "{$this->nama} sedang berlari.";
    }
    public function makan(): void {
        echo "{$this->nama} sedang makan.";
    }
}
//memanggil class
$Milo = new Kucing();
$Milo->nama = "Felis silvestris catus milo";
$Milo->umur = 2;

//memanggil method
$Milo->makan();
$Milo->berlari();
$Milo->perkenalan();
?>