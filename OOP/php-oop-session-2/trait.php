<?php
trait Hi
{
    public function getName()
    {
        echo ' Hi ';
    }
}

trait Welcome
{
    public function getName()
    {
        echo  'Welcome ';
    }

    public function getColor()
    {
        echo ' Red ';
    }
}

class ZStrawberry
{
    use Hi;
}

// class XApple
// {
//     use Hi, Welcome;
// }

$strawberry = new ZStrawberry();
echo  $strawberry->getName();
echo "<br>";
echo "<br>";
// $apple = new XApple();
// echo $apple->getName();
// echo "<br>";
// echo $apple->getColor();
