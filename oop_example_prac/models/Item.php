<?php

require_once 'BaseModel.php';

class Item extends BaseModel
{
    public $name;
    public $price;

    protected function getTableName()
    {
        return "items";
    }

    protected function addNewRec()
    {
        $param = array(':name' => $this->name, ':price' => $this->price);
        return $this->pm->run("INSERT INTO items(name, price) values(:name, :price)", $param);
    }

    protected function updateRec()
    {
        $param = array(':name' => $this->name, ':price' => $this->price, ':id' => $this->id);
        return $this->pm->run("UPDATE items SET name = :name, price = :price WHERE id = :id", $param);
    }
}
