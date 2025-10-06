<?php

include_once 'User.php';


class Account
{
    private $user;
    private $number;
    private $solde;
    private $nomreceive;


    public function __construct(User $user,string $number,float $solde = 0)
    {
        $this->user = $user;
        $this->number = $number;
        $this->solde = $solde;
    }
    
    public function depot($montant)
    {
        $this->solde += $montant;
    
    }

    public function retrait($montant)
    {
        $this->solde -= $montant;
    }

   

    public function Voir_solde()
    {
      echo "Votre solde est ". $this->solde. " £";
    }



    public function transfer(Account $user_transfered, $montant)
    {
      
        if($this->solde === 0){
            echo "Votre transfert doit être supérieur à 0";
            return;
        }

        if($this->solde < $montant){
            echo "Verifier votre solde!!!";
            return;
        }

        $this->solde -= $montant;
        $user_transfered->depot($montant);

        $this->Voir_solde();
        $user_transfered->Voir_solde();

        

    }
}

?>