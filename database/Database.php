<?php

class Database
{
    private $instance = null;

    public function __construct()
    {
        try {
            $this->instance = new PDO('mysql:dbname=metfp;host=localhost', 'root', '');
            // $db->exec('SET NAMES UTF8');
            // echo 'Database connected';
             } catch (PDOException $e) {
            echo $e->getMessage();
             }
           
    }

    public function getDb()
    {
        return $this->instance;
    }

}
