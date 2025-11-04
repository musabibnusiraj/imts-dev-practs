<?php

require_once 'BaseModel.php';

class Customer extends BaseModel
{
    public $name;
    public $mobile;

    protected function getTableName()
    {
        return "customers";
    }

    protected function addNewRec()
    {
        $param = array(':name' => $this->name, ':mobile' => $this->mobile);
        return $this->pm->run("INSERT INTO customers(name, mobile) values(:name, :mobile)", $param);
    }

    protected function updateRec()
    {
        $param = array(':name' => $this->name, ':mobile' => $this->mobile, ':id' => $this->id);
        return $this->pm->run("UPDATE customers SET name = :name, mobile = :mobile WHERE id = :id", $param);
    }
}
