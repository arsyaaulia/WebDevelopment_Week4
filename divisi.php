<?php
require_once 'pdd.php';

class Divisi{
    protected $divisiPDD;
    protected PDD $pdd;

    public function __construct($divisiPDD = null, PDD $pdd = null){
        $this->divisiPDD = $divisiPDD;
        $this->pdd = $pdd;
    }

    public function setDivisiPDD($divisiPDD){
        $this->divisiPDD = $divisiPDD;
    }

    public function getDivisiPDD(){
        return $this->divisiPDD;
    }

    public function setPDD(PDD $pdd){
        $this->pdd = $pdd;
    }
    public function getPDD(){
        return $this->pdd;
    }
    
    public function tampilkanData(){
        echo "Divisi PDD: " . $this->getDivisiPDD() . "<br>";
        echo "ID: " . $this->pdd->getId() . "<br>";
        echo "Nama: " . $this->pdd->getNama() . "<br>";
        echo "Posisi: " . $this->pdd->getPosisi() . "<br>";
        echo "Jurusan: " . $this->pdd->getJurusan() . "<br>";
        echo "Angkatan: " . $this->pdd->getAngkatan() . "<br>";
        echo "Foto: " . $this->pdd->getFoto() . "<br>";
    }
}

?>