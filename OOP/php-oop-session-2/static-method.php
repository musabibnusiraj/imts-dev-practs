<?php

class Greeting
{
    public static function salam()
    {
        echo 'Assalamu Alaikkum';
    }
}

Greeting::salam();

echo '<br>';

class GreetingB
{
    public function __construct()
    {
        self::salam();
    }

    public static function salam()
    {
        echo 'Assalamu Alaikkum, How Are you?';
    }
}

new GreetingB();

echo '<br>';
echo '<br>';
echo '<br>';

class Domain
{
    protected static function getWebsiteName()
    {
        return "ImTS.com";
    }
}

class domainW3 extends Domain
{
    public $websiteName;
    public function __construct()
    {
        $this->websiteName = parent::getWebsiteName();
    }
}

$domainW3 = new domainW3;
echo $domainW3->websiteName;


echo '<br>';
echo '<br>';
echo '<br>';

// class pi
// {
//     public static $value = 3.14159;
// }

// echo pi::$value;

class pi
{
    public static $value = 3.14159;
    public function staticValue()
    {
        return self::$value;
    }
}

$pi = new pi();
echo $pi->staticValue();

echo '<br>';
