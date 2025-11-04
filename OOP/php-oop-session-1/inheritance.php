<?php
class Fruit
{
    public $name;
    public $color;
    public function __construct($name, $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    protected function intro()
    {
        echo "The fruit is {$this->name} and the color is {$this->color}.";
    }
}

// Strawberry is inherited from Fruit
class Strawberry extends Fruit
{
    public function message()
    {

        echo "Am I a fruit or a berry? ";
        $this->intro();
    }
}

// Apple is inherited from Fruit
class Apple extends Fruit
{
    public function message()
    {
        echo "I am a fruit:  ";
        $this->intro();
    }
}

$strawberry = new Strawberry("Strawberry", "red");
$strawberry->message();
// $strawberry->intro();
echo "<br>";
echo "<br>";
$strawberry = new Apple("Apple", "red");
$strawberry->message();
// $strawberry->intro();
