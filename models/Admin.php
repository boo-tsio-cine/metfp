<?php

require_once 'models/Model.php';




class Admin extends Model
{

    public function Inscription($nom,$prenom,$immatricule,$departement,$numberphone,$validpass){
        $inscription = $this->Db->prepare('INSERT INTO utilisateur(nom_utilisateur, prenom_utilisateur, immatricule, departement, numberphone, mdp) VALUES(?,?,?,?,?,?)');
        $inscription->execute([$nom,$prenom,$immatricule,$departement,$numberphone,$validpass]);
    }

    public function Verifyuser($immatricule) {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM utilisateur WHERE immatricule = ?');
        $query->execute([$immatricule]);
        return $query->fetchColumn() > 0; // Retourne true si l'immatricule existe déjà
    }
    
    
    public function verifierConnexion($immatricule, $mdp)
    {
        $stmt = $this->Db->prepare("SELECT * FROM utilisateur WHERE immatricule = :immatricule AND mdp = :mdp");
        $stmt->bindParam(':immatricule', $immatricule);
        $stmt->bindParam(':mdp', $mdp);
        $stmt->execute();
    
        return $stmt->fetch(PDO::FETCH_ASSOC); // Retourne les données de l'utilisateur si trouvé
    }

     
}