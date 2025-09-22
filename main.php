<?php
require_once 'pdd.php';
require_once 'pddBeasiswa.php';
require_once 'divisi.php';

$pdd1 = new PDD(1, "Alicia", "Koordinator", "IMT", 2023, "Alicia.jpg", "3.9", "Gold");

$pdd2 = new pddBeasiswa();
$pdd2->setId(2);
$pdd2->setNama("Edrick");
$pdd2->setPosisi("Koordinator");
$pdd2->setJurusan("IMT");
$pdd2->setAngkatan(2023);
$pdd2->setFoto("Brian.jpg");
$pdd2->setIPK(3.8);
$pdd2->setJenisBeasiswa("Silver"); 

$divisi1 = new Divisi("Divisi GD", $pdd1);
$divisi2 = new Divisi("Divisi PVG", $pdd2);

$divisi1->tampilkanData();
echo "<br>";
$divisi2->tampilkanData();

?>