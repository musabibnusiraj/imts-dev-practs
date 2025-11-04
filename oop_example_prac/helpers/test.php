<?php
require_once './../config.php';
include 'AppManager.php';
$pm = AppManager::getPM();

// // get count without any params
// $count = $pm->getCount("SELECT COUNT(1) as c FROM sales_items");
// echo $count;


// // get count with params
// $name = "Musab";

// $mobile = "0755513162";
// $param = array(':mobile' => $mobile);
// $count = $pm->getCount("SELECT COUNT(1) as c FROM customers WHERE mobile = :mobile", $param);
// echo $count;

// // select records without params
// $recs = $pm->run("SELECT * FROM customers");
// //
// print_r('<pre>');
// print_r($recs);
// print_r('</pre>');


// // select records with params
// $name = "Mishary";
// $mobile = "0755513162";
// $param = array(':name' => $name);
// //
// $recs = $pm->run("SELECT * FROM customers WHERE name = :name", $param);
// // //
// print_r('<pre>');
// print_r($recs);
// print_r('</pre>');

// // insert and get last row id
// $param = array(':name' => 'Mish', ':mobile' => '0755513162');
// $recs = $pm->insertAndGetLastRowId("INSERT INTO customers (name, mobile) VALUES (:name, :mobile)", $param);
// echo $recs;
