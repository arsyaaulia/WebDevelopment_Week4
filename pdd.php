<?php
class PDD{
    protected 
    $id,
    $nama, 
    $posisi, 
    $jurusan, 
    $angkatan, 
    $foto;

    public function __construct($id = null, $nama = null, $posisi = null, $jurusan = null, $angkatan = null, $foto = null, $ipk = null, $jenisBeasiswa = null){
        $this->nama = $nama;
        $this->posisi = $posisi;
        $this->jurusan = $jurusan;
        $this->angkatan = $angkatan;                                                                                                                                                                             ;
        $this->foto = $foto;
    }

    public function setId($id){
        $this->id = $id;
    }
    public function getId(){
        return $this->id;
    }

    public function setNama($nama){
        if(!is_string($nama)){
            throw new Exception("Nama harus berupa string!");
        }
    }
    public function getNama(){
        return $this->nama;
    }

    public function setPosisi($posisi){
        $this->posisi = $posisi;
    }
    public function getPosisi(){
        return $this->posisi;
    }

    public function setJurusan($jurusan){
        $this->jurusan = $jurusan;
    }
    public function getJurusan(){
        return $this->jurusan;
    }

    public function setAngkatan($angkatan){
        $this->angkatan = $angkatan;
    }
    public function getAngkatan(){
        return $this->angkatan;
    }

    public function setFoto($foto){
        $this->foto = $foto;
    }
    public function getFoto(){
        return $this->foto;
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