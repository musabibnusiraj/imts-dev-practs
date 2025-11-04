<?php

require 'animals/Cat.php';
require 'birds/Parrot.php';

$cat = new \Animals\Cat();
$cat->sound();

echo '<br>';
echo '<br>';
echo '<br>';

$parrot = new \Birds\Parrot();
$parrot->sound();
