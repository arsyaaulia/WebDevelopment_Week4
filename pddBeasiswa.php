<?php
require_once 'pdd.php';

class pddBeasiswa extends PDD{
    protected 
    $ipk,
    $jenisBeasiswa;

    public function __construct($id = null, $nama = null, $posisi = null, $jurusan = null, $angkatan = null, $foto = null, $ipk = null, $jenisBeasiswa = null){
        parent::__construct($id, $nama, $posisi, $jurusan, $angkatan, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function setIPK($ipk){
        $this->ipk = $ipk;
    }

    public function getIPK(){
        return $this->ipk;
    }

    public function setJenisBeasiswa($jenisBeasiswa){
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function getJenisBeasiswa(){
        return $this->jenisBeasiswa;
    }

    public function tampilkanData(){
        echo "ID: " . $this->getId() . "<br>";
        echo "Nama: " . $this->getNama() . "<br>";
        echo "Posisi: " . $this->getPosisi() . "<br>";
        echo "Jurusan: " . $this->getJurusan() . "<br>";
        echo "Angkatan: " . $this->getAngkatan() . "<br>";
        echo "Foto: " . $this->getFoto() . "<br>";
        echo "IPK: " . $this->getIPK() . "<br>";
        echo "Jenis Beasiswa: " . $this->getJenisBeasiswa() . "<br>";
    }

}

?>