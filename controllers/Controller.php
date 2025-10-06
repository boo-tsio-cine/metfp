<?php

class Controler
{
    public function redirect($url)
    {
        header("Location:?url=".$url);
    }
}