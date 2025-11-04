<?php

require_once '../../models/Item.php';
$c = new Item();
$result = $c->deleteRec($_GET['item_id']);
if ($result != -1) {
    header('location: list.php');
}
