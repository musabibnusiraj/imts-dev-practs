<?php
interface IFruit
{
    public function getName(): string;
}

class AStrawberry implements IFruit
{
    public function getName(): string
    {
        return  'Strawberry';
    }
}

class AnApple implements IFruit
{
    public function getName(): string
    {
        return  'Apple';
    }
}

$strawberry = new AStrawberry();
echo  $strawberry->getName();
echo "<br>";
echo "<br>";
$strawberry = new AnApple();
echo $strawberry->getName();
