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
    public function intro()
    {
        echo "The fruit is {$this->name} and the color is {$this->color}.";
    }
}

// Overriding Inherited Methods
class MyStrawberry extends Fruit
{
    public $weight;
    public function __construct($name, $color, $weight)
    {
        $this->name = $name;
        $this->color = $color;
        $this->weight = $weight;
    }
    //
    public function intro()
    {
        echo "The fruit is {$this->name}, the color is {$this->color}, and the weight is {$this->weight} gram.";
    }
}

// Apple is inherited from Fruit
class Apple extends Fruit
{
    //
}

$strawberry = new MyStrawberry("Strawberry", "red", 50);
$strawberry->intro();

echo "<br>";
echo "<br>";

$strawberry = new Apple("Apple", "red");
$strawberry->intro();
