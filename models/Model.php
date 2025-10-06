<?php


require_once 'database/Database.php';

class Model
{
    protected $Db = null;

    public function __construct()
    {
        $db = new Database();
        $this->Db = $db->getDb();
    }
}