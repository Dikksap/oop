<?php 
require_once 'cars.php';
require_once 'person.php';

//person
$eko = new person("Eko", "Eko");
$joko = new person("Joko", "Nugoroho");
$budi = new person("Budi", "Nugraha");

//cars
$avanza = new cars("Avanza", "Toyota");
$almaz = new cars("Almaz", "Wuling");
$mobilio = new cars("Mobilio", "Honda");

echo $eko->sayHello() . "<br> <br>";
echo $joko->sayHello() . "<br> <br>";
echo $budi->sayHello() . "<br> <br>";

echo $eko->sayGoodbye() . "<br> <br>";
echo $joko->sayGoodbye() . "<br> <br>";
echo $budi->sayGoodbye() . "<br> <br>";

echo $avanza->getInfo() . "<br> <br>";
echo $almaz->getInfo() . "<br> <br>";
echo $mobilio->getInfo() . "<br> <br>";

echo $avanza->startEngine() . "<br> <br>";
echo $avanza->stopEngine() . "<br> <br>";
echo $almaz->startEngine() . "<br> <br>";
echo $almaz->stopEngine() . "<br> <br>";
echo $mobilio->startEngine() . "<br> <br>";
echo $mobilio->stopEngine() . "<br> <br>";
?>

