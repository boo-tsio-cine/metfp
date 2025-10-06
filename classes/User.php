<?php


class User
{
    private $nom;
    private $adresse;
    
    
    public function __construct($nom, $adresse){
        $this->nom = $nom;
        $this->adresse = $adresse;
    }

    public function detail()
    {
        echo "Nom: ".$this->nom.'<br>';
        echo "Adresse: ".$this->adresse;
    }


}

?>