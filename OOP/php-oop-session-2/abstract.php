<?php
abstract class Fruit
{
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }

    abstract public function intro(): string;
}

// Strawberry is inherited from Fruit
class Strawberry extends Fruit
{
    public function intro(): string
    {
        return  'Hi Strawberry';
    }

    public function message()
    {
        echo "Am I a fruit or a berry? ";
        $this->intro();
    }
}

// Apple is inherited from Fruit
class Apple extends Fruit
{
    public function intro(): string
    {
        return  'Hi Apple';
    }

    public function message()
    {
        echo "I am a fruit:  ";
        $this->intro();
    }
}

$strawberry = new Strawberry("Strawberry");
// $strawberry->message();
echo  $strawberry->intro();
echo "<br>";
echo "<br>";
$strawberry = new Apple("Apple");
// $strawberry->message();
echo $strawberry->intro();
