<?php 

class cars{
    private $name;
    private $brand;

    public function __construct($name, $brand)
    {
        $this->name = $name;
        $this->brand = $brand;
    }

    public function getName()
    {
        return $this->name;
    }
    public function getBrand()
    {
        return $this->brand;
    }
    public function getInfo()
    {
        return "Mobil " . $this->name . " dengan brand " . $this->brand . ".";
    }

    public function startEngine()
    {
        return "mobil ".$this->name." telah dinyalakan!";
    }
    public function stopEngine()
    {
        return "mobil ".$this->name." telah dimatikan!";
    }
}