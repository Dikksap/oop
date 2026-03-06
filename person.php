<?php 

class person
{
    private $firstName;
    private $lastName;

    public function __construct($firstName, $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getfirtstName()
    {
        return $this->firstName;
    }
    public function getlastName()
    {
        return $this->lastName;
    }
    public function getFullName()
    {
        return $this->firstName . " " . $this->lastName;
    }

    public function sayHello()
    {
        return "Halo Nama saya, " . $this->getFullName() . "!";
    }

  public function sayGoodbye()
    {
        return "Selamat tinggal, " . $this->getFullName() . "!";
    }

} 
