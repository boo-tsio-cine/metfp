<?php

require_once 'models/Model.php';




class Etablissement extends Model
{


    public function listeEtablissement()
    {
        $request = $this->Db->prepare('SELECT 
            e.id_etablissement,
            e.type_etablissement,
            e.lieu_etablissement,
            e.id_region,
            r.id_region,
            r.nom_region
        FROM etablissement as e
        INNER JOIN region as r ON e.id_region = r.id_region
        WHERE e.id_region = r.id_region ORDER BY r.nom_region DESC
         ');
        $request->execute();
        return $request->fetchAll();        
    }

    public function afficheRegion()
    {
        $region = $this->Db->prepare('SELECT * FROM region ORDER BY nom_region');
        $region->execute();
        return $region->fetchall();
    }

    public function selectregion(){
        $region = $this->Db->prepare('SELECT lieu_etablissement FROM region ORDER BY nom_region');
        $region->execute();
        return $region->fetchall();
    }

    public function insererEtablissement($type,$lieu,$region)
    {
        $valid = $this->Db->prepare('INSERT INTO etablissement(type_etablissement,lieu_etablissement,id_region) VALUES(?,?,?)');
        $valid->execute([$type,$lieu,$region]);
        // header("Location:insertcapacite.php");

    }
    public function verifierEtablissement($type, $lieu)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM etablissement WHERE type_etablissement = ? AND lieu_etablissement = ?');
        $query->execute([$type, $lieu]);
        return $query->fetchColumn() > 0; // Retourne true si l'établissement existe déjà
    }

    public function findById($id)
    {   
        $request = $this->Db->prepare('SELECT * FROM etablissement WHERE id_etablissement = ?');
        $request->execute([$id]);
        return $request->fetch();
    } 
    
    public function findByIdEtablissement($idetablissement)
    {
        $request = $this->Db->prepare('SELECT 
            e.id_etablissement,
            e.id_region,
            e.lieu_etablissement,
            e.type_etablissement,
            r.nom_region
         FROM etablissement AS e 
         INNER JOIN region AS r ON e.id_region =  r.id_region
         
         WHERE id_etablissement = ?');
        $request->execute([$idetablissement]);
        return $request->fetch();
        
    }

    public function modifEtablissement($id,$lieu, $type){
        $modifetablissement = $this->Db->prepare('
        UPDATE etablissement 
        SET 
           
           
            lieu_etablissement = ?, 
            type_etablissement = ? 
        WHERE id_etablissement = ?');
    return $modifetablissement->execute([$lieu, $type,$id]);

    }
    
  
    public function selectEtab(){
        $etab = $this->Db->prepare('SELECT * FROM etablissement');
        $etab->execute();
        return $etab->rowCount();
    }


//    Capacité d'accueil
    public function afficheCapacite($id)
    {
        // Préparer la requête pour récupérer les capacités d'accueil associées à cet établissement
        $capacite = $this->Db->prepare('SELECT * FROM capacitedaccueil WHERE id_etablissement = ?');
        $capacite->execute([$id]);
        
        // Retourner tous les résultats sous forme de tableau associatif
        return $capacite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insererCapacite($lieu,$id,$region,$nom,$utilisation,$longueur,$largeur,$hauteur,$effectif,$etat ){
     
           
            if ($this->capaciteExists($utilisation, $nom)) {
                return false; 
            }
    
            $capacite = $this->Db->prepare('INSERT INTO capacitedaccueil(effectif_salle,etat,hauteur_salle,id_etablissement,id_region,largeur_salle,longueur_salle,nom_salle,utilisation_salle) VALUES(?,?,?,?,?,?,?,?,?)');
            return $capacite->execute([$effectif, $etat, $hauteur, $id, $region, $largeur, $longueur, $nom, $utilisation]);
      
    }

    public function selectCapacite($idcapacite)
    {
        $query = $this->Db->prepare('SELECT * FROM capacitedaccueil
          WHERE id_capacite = ?');
        $query->execute([$idcapacite]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }
    
    public function modifCapacite($idc,$nom, $utilisation, $longueur, $largeur, $hauteur, $effectif, $etat) {
        $modifcapacite = $this->Db->prepare('
            UPDATE capacitedaccueil 
            SET 
                nom_salle = ?, 
                utilisation_salle = ?, 
                longueur_salle = ?, 
                largeur_salle = ?, 
                hauteur_salle = ?, 
                effectif_salle = ?, 
                etat = ? 
            WHERE id_capacite = ?');
        return $modifcapacite->execute([$nom, $utilisation, $longueur, $largeur, $hauteur, $effectif, $etat, $idc]);
    }
    

    public function findByIdcapacite($idcapacite)
    {
        $request = $this->Db->prepare('SELECT * FROM capacitedaccueil WHERE id_capacite = ?');
        $request->execute([$idcapacite]);
        return $request->fetch();
        
    }

    public function findByIdmetier($idmetier)
    {
        $request = $this->Db->prepare('SELECT * FROM metierporteur WHERE id_metierporteur = ?');
        $request->execute([$idmetier]);
        return $request->fetch();
        
    }


    private function capaciteExists($utilisation, $nom)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM capacitedaccueil WHERE nom_salle = ? AND utilisation_salle = ?');
        $query->execute([$nom, $utilisation]);
        return $query->fetchColumn() > 0; // Retourne vrai si existant
    }


 
    // Métier porteur
    public function afficheMetier($id)
    {
        // Préparer la requête pour récupérer les capacités d'accueil associées à cet établissement
        $capacite = $this->Db->prepare('SELECT * FROM metierporteur WHERE id_etablissement = ?');
        $capacite->execute([$id]);
        
        // Retourner tous les résultats sous forme de tableau associatif
        return $capacite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function metierporteur($lieu, $id, $region,      $formation1,$formation2, $nouveaumetier, $motif, $prevision, $infra, $agrement, $formateur,$materiel){
     
           
        if ($this->metierExists($lieu, $nouveaumetier)) {
            return false; // Utilisation déjà existante
        }

        $metierporteur = $this->Db->prepare('INSERT INTO metierporteur(id_etablissement,lieu_etablissement,	id_region,typeformation1,typeformation2,nouveaumetier,motif,prevision,infrastructure,agrement,formateur,materiel) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)');
        return $metierporteur->execute([ $id,$lieu, $region, $formation1, $formation2, $nouveaumetier, $motif, $prevision, $infra, $agrement, $formateur,$materiel]);
  
    }

    
    public function selectMetier($idmetier)
    {
        $query = $this->Db->prepare('SELECT * FROM metierporteur
          WHERE id_metierporteur = ?');
        $query->execute([$idmetier]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }

    public function modifMetier($typun, $typdeux, $newmetier, $motif, $prevision, $infrastructure, $agrement,$formateur,$materiel,$idm) {
        $modifmetier = $this->Db->prepare('
            UPDATE metierporteur 
            SET 
                typeformation1 = ?, 
                typeformation2 = ?, 
                nouveaumetier = ?, 
                motif = ?, 
                prevision = ?, 
                infrastructure = ?, 
                agrement = ?, 
                formateur = ?, 
                materiel = ?
            WHERE id_metierporteur = ?');
        return $modifmetier->execute([$typun, $typdeux, $newmetier, $motif, $prevision, $infrastructure, $agrement,$formateur,$materiel,$idm]);
    }

    private function metierExists($nouveaumetier, $lieu)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM metierporteur WHERE lieu_etablissement = ? AND nouveaumetier = ?');
        $query->execute([$lieu, $nouveaumetier]);
        return $query->fetchColumn() > 0; // Retourne vrai si existant
    }




    // Obstacle
    public function afficheObstacle($id)
    {
        // Préparer la requête pour récupérer les capacités d'accueil associées à cet établissement
        $capacite = $this->Db->prepare('SELECT * FROM obstacles WHERE id_etablissement = ?');
        $capacite->execute([$id]);
        
        // Retourner tous les résultats sous forme de tableau associatif
        return $capacite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Obstacle( $id, $region,$probleme,$solution){
        // if ($this->ObstacleExists($id, $probleme)) {
        //     return false; // Utilisation déjà existante
        // }

        $metierporteur = $this->Db->prepare('INSERT INTO obstacles(id_etablissement,id_region,probleme,solution) VALUES(?,?,?,?)');
        return $metierporteur->execute([ $id, $region,$probleme,$solution]);
    }
    private function ObstacleExists($probleme, $id)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM metierporteur WHERE lieu_etablissement = ? AND nouveaumetier = ?');
        $query->execute([$id, $probleme]);
        return $query->fetchColumn() > 0; // Retourne vrai si existant
    }
    public function selectObstacles($idobstacles)
    {
        $query = $this->Db->prepare('SELECT * FROM obstacles
          WHERE id_obstacle = ?');
        $query->execute([$idobstacles]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }
    public function modifObstacle($id, $ide, $idr, $probleme, $solution) {
        $modifobstacle = $this->Db->prepare('
            UPDATE obstacles
            SET 
              
                probleme=?,
                solution=?
            WHERE id_obstacle = ?');
        return $modifobstacle->execute([$probleme,$solution,$id]);
    }

    public function findByIdobstacles($idobstacles)
    {
        $request = $this->Db->prepare('SELECT * FROM obstacles WHERE id_obstacle = ?');
        $request->execute([$idobstacles]);
        return $request->fetch();
        
    }
    

    // Partenaire
    public function affichePartenaire($id)
    {
        // Préparer la requête pour récupérer les capacités d'accueil associées à cet établissement
        $capacite = $this->Db->prepare('SELECT * FROM partenaire WHERE id_etablissement = ?');
        $capacite->execute([$id]);
        
        // Retourner tous les résultats sous forme de tableau associatif
        return $capacite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Partenaire($region,$id,$nom,$intitule,$objectif,$duree,$debut,$fin,$app,$realisation,$activite,$prevision){
       

        $partenaire = $this->Db->prepare("INSERT INTO partenaire (id_region, id_etablissement, nom_partenaire, intitule_partenaire, objectif_partenaire, duree_partenaire, debut_partenaire, fin_partenaire, app, realisation, actencours, prevision) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        return $partenaire->execute([$region, $id, $nom, $intitule, $objectif, $duree, $debut, $fin, $app, $realisation, $activite, $prevision]);

    }
    private function partenaireExists($id,$intitule)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM partenaire WHERE id_etablissement = ? AND intitule_partenaire = ?');
        $query->execute([$id, $intitule]);
        return $query->fetchColumn() > 0; // Retourne vrai si existant
    }

    public function findByIdpartenaire($idpartenaires)
    {
        $request = $this->Db->prepare('SELECT * FROM partenaire WHERE id_partenaire = ?');
        $request->execute([$idpartenaires]);
        return $request->fetch();
        
    }

    public function selectPartenaire($idpartenaire)
    {
        $query = $this->Db->prepare('SELECT * FROM partenaire
          WHERE id_partenaire = ?');
        $query->execute([$idpartenaire]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }
    public function modifPartenaire($nom,$intitule,$objectif,$app,$realisation,$activite,$prevision,$dureeexact,$debut,$fin,$idpartenaire) {
        $modifpartenaire = $this->Db->prepare('
            UPDATE partenaire
            SET 
                nom_partenaire=?,
                intitule_partenaire=?,
                objectif_partenaire=?,
                app=?,
                realisation=?,
                actencours=?,
                prevision=?,
                duree_partenaire=?,
                debut_partenaire=?,
                fin_partenaire=?
            WHERE id_partenaire = ?');
        return $modifpartenaire->execute([$nom,$intitule,$objectif,$app,$realisation,$activite,$prevision,$dureeexact,$debut,$fin,$idpartenaire]);
    }

    // Formation
    public function afficheFormation($id)
    {
        
        $capacite = $this->Db->prepare('SELECT * FROM formation WHERE id_etablissement = ?');
        $capacite->execute([$id]);
        
        return $capacite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Formation($region,$id,$metier,$typeformation,$effectif,$effecthomme, $effectfemme, $datedebut, $datefin,$partenaire){
        // if ($this->FormationExists($id, $metier)) {
        //     return false; // Utilisation déjà existante
        // }

        $formation = $this->Db->prepare('INSERT INTO formation(id_region,id_etablissement,metier,type_formation,prevision_effectif,realisation_homme,realisation_femme,date_debut,date_fin,partenaire) VALUES(?,?,?,?,?,?,?,?,?,?)');
        return $formation->execute([$region,$id,$metier,$typeformation,$effectif,$effecthomme, $effectfemme, $datedebut, $datefin,$partenaire]);
    }
    private function FormationExists($id, $metier)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM formation WHERE id_etablissement = ? AND metier = ?');
        $query->execute([$id, $metier]);
        return $query->fetchColumn() > 0; // Retourne vrai si existant
    }

    public function findByIdformation($idformation)
    {
        $request = $this->Db->prepare('SELECT * FROM formation WHERE id_formation = ?');
        $request->execute([$idformation]);
        return $request->fetch();
        
    }

   public function selectFormation($idformation)
    {
        $query = $this->Db->prepare('SELECT * FROM formation
          WHERE id_formation = ?');
        $query->execute([$idformation]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }
    
    public function modifFormation($id,$metier, $forma, $effectif,$effecthomme, $effectfemme, $datedebut, $datefin,$partenaire) {
        $modifformation = $this->Db->prepare('
            UPDATE formation 
            SET 
                metier = ?,
                type_formation = ?,
                prevision_effectif = ?,
                realisation_homme= ?,
                realisation_femme= ?,
                date_debut= ?,
                date_fin= ?,
                partenaire= ?
            WHERE id_formation = ?');
        return $modifformation->execute([$metier,$forma,$effectif,$effecthomme, $effectfemme, $datedebut, $datefin,$partenaire,$id]);
    }
    public function supprimerEtablissement($id)
    {
        try {
            // Supprimer les enregistrements dépendants
            $this->Db->prepare("DELETE FROM activite WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM capacitedaccueil WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM formateur WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM formation WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM materiels WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM metierporteur WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM notifications WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM obstacles WHERE id_etablissement = ?")->execute([$id]);
            $this->Db->prepare("DELETE FROM partenaire WHERE id_etablissement = ?")->execute([$id]);
    
            // Supprimer l'établissement après avoir supprimé les dépendances
            $query = $this->Db->prepare("DELETE FROM etablissement WHERE id_etablissement = ?");
            $query->execute([$id]);
    
            return true;
        } catch (PDOException $e) {
            error_log("Erreur SQL : " . $e->getMessage()); // Enregistrer l'erreur
            return false;
        }
    }
    
    public function supprimerFormation($id)
    {
        $query = $this->Db->prepare("DELETE FROM formation WHERE id_formation = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }
    public function supprimerPartenaire($id)
    {
        $query = $this->Db->prepare("DELETE FROM partenaire WHERE id_partenaire = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }

    public function supprimerActivite($id)
    {
        $query = $this->Db->prepare("DELETE FROM activite WHERE id_activite = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }
    
    public function supprimerCapacite($id)
    {
        $query = $this->Db->prepare("DELETE FROM capacitedaccueil WHERE id_capacite = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }

    public function supprimerFormateur($id)
    {
        $query = $this->Db->prepare("DELETE FROM formateur WHERE id_formateur = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }

    public function supprimerMateriel($id)
    {
        $query = $this->Db->prepare("DELETE FROM materiels WHERE id_materiel = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }

    public function supprimerMetier($id)
    {
        $query = $this->Db->prepare("DELETE FROM metierporteur WHERE id_metierporteur = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }

    public function supprimerObstacle($id)
    {
        $query = $this->Db->prepare("DELETE FROM obstacles WHERE id_obstacle = ?");
        
        if ($query->execute([$id])) {
            return true;
        } else {
            error_log("Erreur SQL : " . implode(", ", $query->errorInfo())); // Stocker l'erreur
            return false;
        }
    }



    // Formateur
    public function afficheFormateur($id)
    {
        // Préparer la requête pour récupérer les capacités d'accueil associées à cet établissement
        $capacite = $this->Db->prepare('SELECT * FROM formateur WHERE id_etablissement = ?');
        $capacite->execute([$id]);
        
        // Retourner tous les résultats sous forme de tableau associatif
        return $capacite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Formateur($region,$id,$nom,$prenom,$genre,$immatricule,$diplome,$matiere,$specialite,$orange,$airtel,$telma,$volhor){
        // if ($this->FormateurExists($nom, $matiere)) {
        //     return false; // Utilisation déjà existante
        // }

        $formateur = $this->Db->prepare('INSERT INTO formateur(id_region,id_etablissement,nom_formateur,prenom_formateur,im,genre,diplome,matiere,specialite,orange,airtel,telma,volumehoraire) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)');
        return $formateur->execute([$region,$id,$nom,$prenom,$immatricule,$genre,$diplome,$matiere,$specialite,$orange,$airtel,$telma,$volhor]);
    }
    private function FormateurExists($nom, $matiere)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM formateur WHERE nom_formateur = ? AND matiere = ?');
        $query->execute([$nom, $matiere]);
        return $query->fetchColumn() > 0; // Retourne vrai si existant
    }
    
    public function findByIdformateur($idformateur)
    {
        $request = $this->Db->prepare('SELECT * FROM formateur WHERE id_formateur= ?');
        $request->execute([$idformateur]);
        return $request->fetch();
        
    }

    public function selectFormateur($idformateur)
    {
        $query = $this->Db->prepare('SELECT * FROM formateur
          WHERE id_formateur = ?');
        $query->execute([$idformateur]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }
    
    public function modifFormateur($nom,$prenom,$genre,$immatricule,$diplome,$matiere,$specialite,$orange,$airtel,$telma,$volhor,$id) {
        $modifformateur = $this->Db->prepare('
            UPDATE formateur
            SET 
               nom_formateur = ?,
               prenom_formateur = ?,
               im =? , 
               genre = ?,
               diplome = ?,
               matiere = ?,
               specialite = ?,
               orange = ?,
                airtel= ?,
                telma = ?,
                volumehoraire= ? 
            WHERE id_formateur = ?');
        return $modifformateur->execute([$nom,$prenom, $immatricule,$genre,$diplome,$matiere,$specialite,$orange,$airtel,$telma,$volhor,$id]);
    }

 

    

    // Materiel
    public function afficheMateriel($id)
    {
        // Préparer la requête pour récupérer les capacités d'accueil associées à cet établissement
        $capacite = $this->Db->prepare('SELECT * FROM materiels WHERE id_etablissement = ?');
        $capacite->execute([$id]);
        
        // Retourner tous les résultats sous forme de tableau associatif
        return $capacite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Materiel($region,$id,$typemateriel,$designation,$spectech,$unite,$qtt,$etat,$observation){
        // if ($this->MaterielExists($id, $designation)) {
        //     return false; // Utilisation déjà existante
        // }

        $materiel = $this->Db->prepare('INSERT INTO materiels(id_region,id_etablissement,type_materiel,designation_materiel,specification_technique_materiel,unite_materiel,quantite_materiel,etat_materiel,observations_materiel) VALUES(?,?,?,?,?,?,?,?,?)');
        return $materiel->execute([$region,$id,$typemateriel,$designation,$spectech,$unite,$qtt,$etat,$observation]);
    }

    public function selectMateriel($idmateriel)
    {
        $query = $this->Db->prepare('SELECT * FROM materiels
          WHERE id_materiel = ?');
        $query->execute([$idmateriel]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }

    public function modifMateriel($id, $ide, $idr,$type,  $designation, $specification, $unite, $quantite, $etat, $observation) {
        $modifmateriel = $this->Db->prepare('
            UPDATE materiels
            SET 
                type_materiel=?,
                designation_materiel=?,
                specification_technique_materiel=?,
                unite_materiel=?,
                quantite_materiel=?,
                etat_materiel=?,
                observations_materiel=?
            WHERE id_materiel = ?');
        return $modifmateriel->execute([$type, $designation,$specification, $unite, $quantite,$etat, $observation, $id]);
    }

    private function MaterielExists($id, $designation)
    {
        $query = $this->Db->prepare('SELECT COUNT(*) FROM materiels WHERE id_etablissement = ? AND designation_materiel = ?');
        $query->execute([$id, $designation]);
        return $query->fetchColumn() > 0; // Retourne vrai si existant
    }

   
    public function findByIdmateriel($idmateriel)
    {
        $request = $this->Db->prepare('SELECT * FROM materiels WHERE id_materiel= ?');
        $request->execute([$idmateriel]);
        return $request->fetch();
        
    }


    // Activite
    public function afficheActivite($id)
    {
        // Préparer la requête pour récupérer les capacités d'accueil associées à cet établissement
        $activite = $this->Db->prepare('SELECT * FROM activite WHERE id_etablissement = ?');
        $activite->execute([$id]);
        
        // Retourner tous les résultats sous forme de tableau associatif
        return $activite->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEtablissementInactif() {
        // Requête SQL pour récupérer les établissements inactifs
        $sql = "SELECT id_etablissement, MAX(date_insertion) AS derniere_activite
                FROM activite
                GROUP BY id_etablissement
                HAVING MAX(date_insertion) < DATE_SUB(NOW(), INTERVAL 2 MONTH)";
    
        $stmt = $this->Db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retourne les résultats sous forme de tableau associatif
    }
    
    
    public function insererNotification($id_etablissement, $message) {
        // Récupérer la date actuelle pour éviter les doublons par date
        $currentDate = date('Y-m-d H:i:s');
    
        // Vérifier si une notification existe déjà pour cet établissement
        // et si la dernière notification date de moins de 1 mois
        $stmt = $this->Db->prepare("
            SELECT COUNT(*), MAX(date_creation) AS last_notification_date
            FROM notifications
            WHERE id_etablissement = ?
        ");
        $stmt->execute([$id_etablissement]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
        // Si une notification existe et que la dernière est inférieure à 1 mois
        if ($result['COUNT(*)'] > 0) {
            // Récupérer la date de la dernière notification
            $lastNotificationDate = $result['last_notification_date'];
    
            // Comparer si la dernière notification est inférieure à 1 mois
            $lastNotificationTimestamp = strtotime($lastNotificationDate);
            $currentTimestamp = strtotime($currentDate);
    
            // Si la différence est inférieure à 1 mois, ne pas insérer la notification
            if (($currentTimestamp - $lastNotificationTimestamp) < 30 * 24 * 60 * 60) {
                // La dernière notification est trop récente (moins de 1 mois)
                return false;
            }
        }
    
        // Récupérer le lieu de l'établissement
        $stmt = $this->Db->prepare("SELECT lieu_etablissement FROM etablissement WHERE id_etablissement = ?");
        $stmt->execute([$id_etablissement]);
        $etablissement = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($etablissement) {
            $lieu = $etablissement['lieu_etablissement'];
            $message = str_replace("ID {$id_etablissement}", "situé à {$lieu}", $message);
        }
    
        // Insérer la notification dans la base de données
        try {
            $sql = $this->Db->prepare("INSERT INTO notifications (id_etablissement, message, lu, date_creation) VALUES (?, ?, ?, ?)");
            $result = $sql->execute([$id_etablissement, $message, 0, $currentDate]); // 0 pour "non lu", ajout de la date de création
    
            if ($result) {
                return true; // Notification insérée avec succès
            } else {
                return false; // Erreur d'insertion
            }
        } catch (Exception $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }    
    
    public function testDbConnection() {
        try {
            $stmt = $this->Db->query("SELECT 1");
            echo "✅ Connexion à la base de données réussie !";
        } catch (PDOException $e) {
            echo "❌ Erreur de connexion à la base de données : " . $e->getMessage();
        }
    }
    

    public function shownotification() {
        $sql = $this->Db->prepare("SELECT * FROM notifications ORDER BY date_creation DESC");
        $sql->execute(); 
        return $sql->fetchAll(PDO::FETCH_ASSOC); 
    }

    public function lunotif($lu, $id) {
        $modifnotif = $this->Db->prepare('
        UPDATE notifications
        SET lu = ?
        WHERE id = ?');
        return $modifnotif->execute([$lu, $id]);
    }
    
    
      
     // Méthode pour compter les notifications non lues
     public function countUnreadNotifications() {
        // Préparer la requête pour compter les notifications où 'lu' = 0
        $stmt = $this->Db->prepare("SELECT COUNT(*) FROM notifications WHERE lu = 0");

        // Exécuter la requête
        $stmt->execute();

        // Récupérer et retourner le nombre de notifications non lues
        return $stmt->fetchColumn(); 
    }


    public function findByIdactivite($idactivite)
    {
        $request = $this->Db->prepare('SELECT * FROM activite WHERE id_activite= ?');
        $request->execute([$idactivite]);
        return $request->fetch();
        
    }




    public function Activite($region, $id, $typeactivite, $activite, $sousact, $produit, $compte, $pcop, $montant, $realise, $actencours){
        // Changer le nom de la variable pour éviter le conflit
        $stmt = $this->Db->prepare('INSERT INTO activite(id_region, id_etablissement, type_activite, activite, sous_activite, produit, compte, libelle_pcop, montant, realise, encours) VALUES(?,?,?,?,?,?,?,?,?,?,?)');
        return $stmt->execute([$region, $id, $typeactivite, $activite, $sousact, $produit, $compte, $pcop, $montant, $realise, $actencours]);
    }


   
    
    public function selectActivite($idactivite)
    {
        $query = $this->Db->prepare('
            SELECT 
                a.id_activite,
                a.id_etablissement,
                a.type_activite,
                a.sous_activite,
                a.produit,
                a.compte,
                a.libelle_pcop,
                a.montant,
                a.realise,
                a.encours,
                e.lieu_etablissement,
                e.type_etablissement
            FROM activite AS a 
            INNER JOIN etablissement AS e 
                ON a.id_etablissement = e.id_etablissement
            WHERE a.id_activite = ?
        ');
    
        $query->execute([$idactivite]);
        $post = $query->fetch(PDO::FETCH_ASSOC);
    
    
        return $post ?: []; // Retourne un tableau vide si aucun résultat
    }
        

    public function modifActivite($type, $act, $sous,  $prod, $compte, $libelle, $montant, $realise,  $encours, $id) {
        $modifactivite = $this->Db->prepare('
            UPDATE activite
            SET 
            type_activite=?,
                activite=?,
                sous_activite=?,
                produit=?,
                compte=?,
               libelle_pcop=?,
               montant=?,
               realise=?,
               encours=?

            WHERE id_activite = ?');
        return $modifactivite->execute([ $type, $act, $sous,  $prod, $compte, $libelle, $montant, $realise,  $encours, $id]);
    }

    public function getRegionWithEtablissements($id_region) {
        // Récupérer le nom de la région
        $query_region = "SELECT nom_region FROM region WHERE id_region = :id_region";
        $stmt_region = $this->Db->prepare($query_region);
        $stmt_region->bindParam(':id_region', $id_region, PDO::PARAM_INT);
        $stmt_region->execute();
        $region = $stmt_region->fetch(PDO::FETCH_ASSOC);

        if (!$region) {
            return null; // Si l'ID de la région n'existe pas, on retourne null
        }

        // Récupérer les établissements associés
        $query_etablissements = "SELECT * FROM etablissement WHERE id_region = :id_region";
        $stmt_etablissements = $this->Db->prepare($query_etablissements);
        $stmt_etablissements->bindParam(':id_region', $id_region, PDO::PARAM_INT);
        $stmt_etablissements->execute();
        $etablissements = $stmt_etablissements->fetchAll(PDO::FETCH_ASSOC);

        return [
            'nom_region' => $region['nom_region'],
            'etablissements' => $etablissements
        ];
    }

    public function getTypeEtab($type_etablissement) {
        // Récupérer le nom de la région
        $query = "SELECT * FROM etablissement WHERE type_etablissement = :type_etablissement";
        $stmt = $this->Db->prepare($query_etablissement);
        $stmt->bindParam(':type_etablissement', $type_etablissement, PDO::PARAM_INT);
        $stmt->execute();
        $etablissement = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$etablissement) {
            return null; // Si l'ID de la région n'existe pas, on retourne null
        }

        // Récupérer les établissements associés
        $query_region = "SELECT * FROM region WHERE id_region = :id_region";
        $stmt_region = $this->Db->prepare($query_region);
        $stmt_region->bindParam(':id_region', $id_region, PDO::PARAM_INT);
        $stmt_region->execute();
        $region = $stmt_region->fetch(PDO::FETCH_ASSOC);

        return [
            'type_etablissement' => $type_etablissement,
            'etablissements' => $etablissements
        ];
    }


    public function numberNotif(){
        $stmt = $this->Db->prepare("SELECT COUNT(*) FROM notifications WHERE lu = 0");

        $stmt->execute();
        return $stmt->fetchColumn();
    

    }

}