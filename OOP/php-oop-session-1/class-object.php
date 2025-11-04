<?php
class MyFruit
{
    // Properties
    public $name;
    public $color;

    // Methods
    function setName($name)
    {
        $this->name = $name;
    }

    function getName()
    {
        return $this->name;
    }

    // Methods for color
    function setColor($color)
    {
        $this->color = $color;
    }

    function getColor()
    {
        return $this->color;
    }
}

class Car
{
    // Properties
    public $name;
    public $brand;

    // Methods
    function setName($name)
    {
        $this->name = $name;
    }

    function getName()
    {
        return $this->name;
    }

    // Methods for brand
    function setBrand($brand)
    {
        $this->brand = $brand;
    }

    function getBrand()
    {
        return $this->brand;
    }
}

$apple = new MyFruit();
$apple->setName('Apple');
$apple->setColor('Red');

$banana = new MyFruit();
$banana->setName('Banana');
$banana->setColor('Yellow');

$guava = new MyFruit();
$guava->setName('Guava');
$guava->setColor('Green');

echo 'Name: ' . $apple->getName();
echo "<br>";
echo 'Color: ' .  $apple->getColor();
echo "<br>";
echo "<br>";
echo "<br>";
echo 'Name: ' . $banana->getName();
echo "<br>";
echo 'Color: ' .  $banana->getColor();
echo "<br>";
echo "<br>";
echo 'Name: ' . $guava->getName();
echo "<br>";
echo 'Color: ' .  $guava->getColor();
echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
echo "---------- instanceof ------------";
echo "<br>";
$bmw = new Car();
var_dump($bmw instanceof Car);
