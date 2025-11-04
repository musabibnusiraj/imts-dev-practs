<?php

require_once '../../models/Customer.php';
$c = new Customer();
$result = $c->deleteRec($_GET['cust_id']);
if ($result != -1) {
    header('location: list.php');
}
