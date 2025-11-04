<?php
class YourFruit
{
    public $name;
    public $color;
    public $weight;

    public function set_name($n)
    {  // a public function (default)
        $this->name = $n;
    }

    protected function set_color($n)
    { // a protected function
        $this->color = $n;
    }

    private function set_weight($n)
    { // a private function
        $this->weight = $n;
    }
}

$mango = new YourFruit();
$mango->set_name('Mango'); // OK
// ERROR
// $mango->set_color('Yellow'); // ERROR
// $mango->set_weight('300'); // ERROR
