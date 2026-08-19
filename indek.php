<?php

// 1. CLASS
class Ekskul {
    public $namaEkskul;
    public $pembina;

    public function __construct($nama, $pembina) {
        $this->namaEkskul = $nama;
        $this->pembina    = $pembina;
    }

    public function getInfo() {
        return "Ekskul " . $this->namaEkskul . " dibina oleh " . $this->pembina;
    }
}

// 2. OBJECT
$ekskul1 = new Ekskul("Paskibra", "Pak Budi");
$ekskul2 = new Ekskul("Coding Club", "Bu Siti");

// 3. TAMPILKAN
echo $ekskul1->getInfo();
echo "<br>";
echo $ekskul2->getInfo();

?>