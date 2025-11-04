<?php
class Fruit
{
    // Properties
    public $name;
    public $color;

    function __construct($name, $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    function getName()
    {
        return $this->name;
    }

    function getColor()
    {
        return $this->color;
    }

    function __destruct()
    {
        echo "<br>";
        echo "<br>";
        echo "The fruit name is {$this->name}.";
        echo "The fruit color is {$this->color}.";
        echo "<br>";
        echo "<br>";
    }
}

$apple = new Fruit('Apple', 'Red');

$banana = new Fruit('Banana', 'Yellow');

$guava = new Fruit('Guava', 'Green');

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
