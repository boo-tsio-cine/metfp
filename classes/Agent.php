<?php

include_once 'User.php';

class Agent extends User
{
    private $post;

    public function __construct($nom,$adresse,$post){
        parent::__construct($nom,$adresse);
        $this->post = $post;
    }

}