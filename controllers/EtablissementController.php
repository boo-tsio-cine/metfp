<?php
require_once 'models/Etablissement.php';
require_once 'controllers/Controller.php';
require_once 'models/Model.php';


// ATo no miantso ny model
    class EtablissementController extends Controler
    {

        // MODELS
        private $post;
        private $message = [];
        private $niv1 = [];
        private $section = [];
     
        
        public function __construct()
        {
            $this->post = new Etablissement;
           
        }

        // List des post
        public function afficheetablissement()
        {
            $nbrnotif = $this->post->numberNotif();

            $etablissement = $this->post->listeEtablissement();
            
            require_once 'views/list/etablissement.php';
        }
        
        public function numbernotif(){
            $nbrnotif = $this->post->numberNotif();




            require_once 'views/notification/notification.php';

        }
        
        // créer un établissement
        public function insereretablissement()
        {
            
            $nbrnotif = $this->post->numberNotif();

          if(isset($_POST['btn-create'])){
            $type = htmlspecialchars($_POST['type']);
            $lieu = htmlspecialchars($_POST['lieu']);
            $region = htmlspecialchars($_POST['region']);
            
            //  var_dump($titre,$contenu,$category);
            if(!empty($type) && !empty($lieu) && !empty($region)){

               
                if ($this->post->verifierEtablissement($type, $lieu)) {
                    $this->message[] = "Un établissement avec ce type et lieu existe déjà.";
                } else {
                    // Insère l'établissement
                    $this->post->insererEtablissement($type, $lieu, $region);
                    $this->message[] = "Votre établissement a été créé avec succès.";
                }
                  
                
            
              
                }else{
                    $this->message[]="information incomplète";
                }
            }
            
            
            $mess = $this->message;
            
            $regions = $this->post->afficheRegion();

             require_once 'views/post/insereretablissement.php';


        }

        // liste des région
        public function afficheregion(){
           
            $regions = $this->post->afficheRegion();
            return $regions;

        }

        public function viewregion(){
           
            $nbrnotif = $this->post->numberNotif();

            $regions = $this->post->afficheRegion();
            return $regions;
            require_once('views/modification/etablissement.php');

        }

        public function seeregion(){
           
            $nbrnotif = $this->post->numberNotif();

            $regions = $this->post->afficheRegion();
            return $regions;
            require_once('views/recherche/region.php');

        }

        public function headermodif(){
            $nbrnotif = $this->post->numberNotif();

            $this->message[]="hello";
            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/layouts/headermodif.php';

        }
        


        public function modifetablissement(){
            $nbrnotif = $this->post->numberNotif();

            $idetablissement = isset($_GET['idetablissement']) ? intval($_GET['idetablissement']) : 0;
        
            if ($idetablissement > 0) {
                $post = $this->post->findByIdEtablissement($idetablissement);
                $metier = $this->post->selectEtab($idetablissement); 
            }
           if(isset($_POST['etablissementmodifier'])){
           
      
            $id = htmlspecialchars($_POST['idetablissement']);
            
           
            $lieu = htmlspecialchars($_POST['lieu']);
            $type= htmlspecialchars($_POST['type']);
           
            
            if ( !empty($lieu) && !empty($type)){

                $result = $this->post->modifEtablissement($id,$lieu, $type);
                    if ($result) {
                         

                        $this->message[] = "Etablissement modifiée avec succès.";
                       
                    }
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/etablissement.php");
        }

        
        public function affichecapacite()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
         
           
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $capacites = $this->post->afficheCapacite($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require_once 'views/list/listcapacite.php';
        }
        
        public function modifcapacite()
        {
            $nbrnotif = $this->post->numberNotif();

            $idCapacite = isset($_GET['idc']) ? intval($_GET['idc']) : 0;
        
            if ($idCapacite > 0) {
                $post = $this->post->findByIdcapacite($idCapacite); // Récupère l'établissement
                $capacites = $this->post->selectCapacite($idCapacite); // Récupère les capacités
            }
           if(isset($_POST['capacitemodifier'])){
           
            $id = htmlspecialchars($_POST['idetablissement']);
            $idc = htmlspecialchars($_POST['idc']);
            
           
            $nom = htmlspecialchars($_POST['nom']);
            $utilisation = htmlspecialchars($_POST['utilisation']);
            $longueur = htmlspecialchars($_POST['longueur']);
            $largeur = htmlspecialchars($_POST['largeur']);
            $hauteur = htmlspecialchars($_POST['hauteur']);
            $effectif = htmlspecialchars($_POST['effectif']);
            $etat = htmlspecialchars($_POST['etat']);
            
            if (!empty($nom) && !empty($utilisation) && !empty($longueur) && !empty($largeur) && !empty($hauteur) && !empty($effectif) && !empty($etat) && !empty($idc)){

                $result = $this->post->modifCapacite($idc,$nom, $utilisation, $longueur, $largeur, $hauteur, $effectif, $etat);
                    if ($result) {
                         

                        $this->message[] = "Modification avec succès.";
                    
                        // $this->message[]=$idc;
                       
                    }
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/capacite.php");
            
        }

        public function inserercapacite(){
        
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['createcapacite'])){
                $type = htmlspecialchars($_POST['type']);
                $lieu = htmlspecialchars($_POST['lieu']);
                $id = htmlspecialchars($_POST['id']);
                
                $region = htmlspecialchars($_POST['region']);
                $nom = htmlspecialchars($_POST['nomsalle']);
                $utilisation = htmlspecialchars($_POST['utilisation']);
                $longueur = htmlspecialchars($_POST['longueur']);
                $largeur = htmlspecialchars($_POST['largeur']);
                $hauteur = htmlspecialchars($_POST['hauteur']);
                $effectif = htmlspecialchars($_POST['effectif']);
                $etat = htmlspecialchars($_POST['etats']);
                
                if (!empty($type) && !empty($lieu)  && !empty($region) && !empty($nom) && !empty($utilisation) && !empty($longueur) && !empty($largeur) && !empty($hauteur) && !empty($effectif) && !empty($etat)) {

                    $result = $this->post->insererCapacite($lieu, $id, $region, $nom, $utilisation, $longueur, $largeur, $hauteur, $effectif, $etat);
                    if ($result) {
                            // Stockage des variables dans la session


                        $this->message[] = "Capacité insérée avec succès.";
                        $post = $this->post->findById($_GET['id']);

                        // header("Location:views/post/capacite.php"); 
                        // exit;
                    } else {
                        $this->message[] = "Cette salle existe déjà pour cet établissement .";
                    }
                } else {
                    $this->message[] = "Tous les champs doivent être remplis.";
                }
            }
            // $this->message[]="hello";
            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/capacite.php';
        }

        public function modifmetier()
        {
            $nbrnotif = $this->post->numberNotif();

            $idMetier = isset($_GET['idmetier']) ? intval($_GET['idmetier']) : 0;
            // var_dump($idMetier); exit;
        
            if ($idMetier > 0) {
                // var_dump($idMetier); exit;

                $post = $this->post->findByIdmetier($idMetier);
                    ; // Récupère l'établissement
                $metier = $this->post->selectMetier($idMetier); // Récupère les capacités
            }
           if(isset($_POST['metiermodifier'])){
           
            $id = htmlspecialchars($_POST['idetablissement']);
            $idm = htmlspecialchars($_POST['id']);
            
           
            $typun = htmlspecialchars($_POST['typun']) ?: 'néant';
            $typdeux = htmlspecialchars($_POST['typdeux']) ?: 'néant';
            $newmetier = htmlspecialchars($_POST['newmetier']) ?: 'néant';
            $motif = htmlspecialchars($_POST['motif']) ?: 'néant';
            $prevision = htmlspecialchars($_POST['prevision']) ?: 'néant';
            $infrastructure = htmlspecialchars($_POST['infrastructure']) ?: 'néant';
            $agrement = htmlspecialchars($_POST['agrement']) ?: 'néant';
            $formateur = htmlspecialchars($_POST['formateur']) ?: 'néant';
            $materiel = htmlspecialchars($_POST['materiel']) ?: 'néant';
           
            
            if (!empty($typun) && !empty($newmetier) && !empty($motif) && !empty($prevision) && !empty($infrastructure) && !empty($agrement) && !empty($formateur) && !empty($materiel)){

                $result = $this->post->modifMetier($typun, $typdeux, $newmetier, $motif, $prevision, $infrastructure, $agrement,$formateur,$materiel,$idm);
                    if ($result) {
                         

                        $this->message[] = "Métier porteur modifiée avec succès.";
                       
                    }
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/metier.php");
            
        }


        public function affichemetierporteur()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $metier = $this->post->afficheMetier($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require_once 'views/list/listmetier.php';
        }

        public function metierporteur(){
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['addmetier'])){
                $type = htmlspecialchars($_POST['type']);
                $id = htmlspecialchars($_POST['id']);
                $lieu = htmlspecialchars($_POST['lieu']);
                $region = htmlspecialchars($_POST['region']);
               $formation1 = htmlspecialchars($_POST['formation1']) ?: 'néant';

               $formation2 = htmlspecialchars($_POST['formation2']);
                $nouveaumetier = htmlspecialchars($_POST['nouveaumetier']) ?: 'néant';
                $motif = htmlspecialchars($_POST['motif']) ?: 'néant';
                $prevision = htmlspecialchars($_POST['prevision']) ?: 'néant';
                $infra = htmlspecialchars($_POST['infrastructure']) ?: 'néant';
                $agrement = htmlspecialchars($_POST['agrement']) ?: 'néant';
                $formateur = htmlspecialchars($_POST['formateur']) ?: 'néant';
                $materiel = htmlspecialchars($_POST['materiel']) ?: 'néant';


                
                if (!empty($type) && !empty($lieu) && !empty($id) && !empty($region) && !empty($formation1) && !empty($nouveaumetier) && !empty($motif) && !empty($prevision) && !empty($infra) && !empty($agrement) && !empty($formateur) && !empty($materiel)) {
                    
                    if($formation1==$formation2){
                        $this->message[] = "Veuillez verifier car les deux type de formation son le même";

                    }else{
                    
                        $motiftranslate = 
                        $result = $this->post->metierPorteur($lieu, $id, $region, $formation1, $formation2, $nouveaumetier, $motif, $prevision, $infra, $agrement, $formateur,$materiel);
                        if ($result) {
                            $this->message[] = "Metier porteur insérée avec succès.";
                            $post = $this->post->findById($_GET['id']);
                     
                          
                        
                        } else {
                            $this->message[] = "Ce metier existe déjà pour cet établissement.";
                        }
                    }

                } else {
                    $this->message[] = "Tous les champs doivent être remplis.";
                    
                    
                }
            }
            
            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/metierporteur.php';
        }
        

        public function modifobstacle(){
            $nbrnotif = $this->post->numberNotif();

            $idobstacles = isset($_GET['idobstacles']) ? intval($_GET['idobstacles']) : 0;
        
            if ($idobstacles > 0) {
                $post = $this->post->findByIdObstacles($idobstacles); // Récupère l'établissement
                $metier = $this->post->selectObstacles($idobstacles); // Récupère les capacités
            }
           if(isset($_POST['obstaclesmodifier'])){
           
            $ide = htmlspecialchars($_POST['ide']);
            $idr = htmlspecialchars($_POST['idr']);
            $id = htmlspecialchars($_POST['ido']);
            $probleme = htmlspecialchars($_POST['probleme']) ?: 'néant';
            $solution = htmlspecialchars($_POST['solution']) ?: 'néant';
           
            
            if (!empty($id) && !empty($ide) && !empty($idr) && !empty($probleme) && !empty($solution)){

                $result = $this->post->modifObstacle($id, $ide, $idr, $probleme, $solution);
                    if ($result) {
                         

                        $this->message[] = "Ostacle modifiée avec succès.";
                       
                    }
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/obstacle.php");
        }

        public function modifmateriel(){
            $nbrnotif = $this->post->numberNotif();

            $idmateriel = isset($_GET['idmateriel']) ? intval($_GET['idmateriel']) : 0;
        
            if ($idmateriel > 0) {
                $post = $this->post->findByIdMateriel($idmateriel); // Récupère l'établissement
                $materiel = $this->post->selectMateriel($idmateriel); // Récupère les capacités
            }
           if(isset($_POST['materielmodifier'])){
           
            $ide = htmlspecialchars($_POST['ide']);
            $idr = htmlspecialchars($_POST['idr']);
            $id = htmlspecialchars($_POST['id']);
            $type = htmlspecialchars($_POST['typemateriel']);
            $designation = htmlspecialchars($_POST['designation']);
            $specification = htmlspecialchars($_POST['spectech']);
            $unite = htmlspecialchars($_POST['unite']);
            $quantite = htmlspecialchars($_POST['qtt']);
            $etat = htmlspecialchars($_POST['etat']);
            $observation = htmlspecialchars($_POST['observation']);
                        
            if (!empty($id) && !empty($ide) && !empty($idr) && !empty($designation) && !empty($specification) && !empty($unite) && !empty($quantite) && !empty($etat) && !empty($observation) ){

                $result = $this->post->modifMateriel($id, $ide, $idr,$type, $designation, $specification, $unite, $quantite, $etat, $observation);
                    if ($result) {
                         

                        $this->message[] = "Materiel modifiée avec succès.";
                       
                    }
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/materiel.php");
        }

         public function afficheobstacle()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $obstacle = $this->post->afficheObstacle($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require_once 'views/list/listobstacle.php';
        }

        public function obstacle(){
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['obstacle'])){

                $type = htmlspecialchars($_POST['type']);
                $id = htmlspecialchars($_POST['id']);
                $lieu = htmlspecialchars($_POST['lieu']);
                $region = htmlspecialchars($_POST['region']);
                $solution = htmlspecialchars($_POST['solution']);
                $probleme = htmlspecialchars($_POST['probleme']);
                
                if(!empty($probleme)){
                    if(empty($solution)){
                        $solution = "néant";

                            // $this->message[] = $solution;
                    }
                    $result = $this->post->Obstacle( $id, $region,$probleme,$solution);
                    if ($result) {
                        $this->message[] = "Obstacle insérée avec succès.";
                        $post = $this->post->findById($_GET['id']);

                    } else {
                        $this->message[] = "L'utilisation existe déjà pour ce nom.";
                    }
                }


            }
            
            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/obstacle.php';
        }

         public function affichepartenaire()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $partenaire = $this->post->affichePartenaire($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require_once 'views/list/listpartenaire.php';
        }

        public function partenaire(){
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['partenaire'])){
                $type = htmlspecialchars($_POST['type']) ?: 'néant';
                $id = htmlspecialchars($_POST['id']) ?: 'néant';
                $lieu = htmlspecialchars($_POST['lieu']) ?: 'néant';
                $region = htmlspecialchars($_POST['region']) ?: 'néant';
                $nom = htmlspecialchars($_POST['nom']) ?: 'néant';
                $intitule = htmlspecialchars($_POST['intitule']) ?: 'néant';
                $objectif = htmlspecialchars($_POST['objectif']) ?: 'néant';
                $dure = htmlspecialchars($_POST['duree']) ?: 'néant';
                $date = htmlspecialchars($_POST['date']) ?: 'néant';
                $app = htmlspecialchars($_POST['app']) ?: 'néant';
                $debutjours = htmlspecialchars($_POST['debutjours']) ?: ' ';
                $debutmois = htmlspecialchars($_POST['debutmois']) ?: ' ';
                $debutannee = htmlspecialchars($_POST['debutannee']) ?: ' ';
                $finjours = htmlspecialchars($_POST['finjours']) ?: ' ';
                $finmois = htmlspecialchars($_POST['finmois']) ?: ' ';
                $finannee = htmlspecialchars($_POST['finannee']) ?: ' ';
                $realisation = htmlspecialchars($_POST['realisation']) ?: 'néant';
                $activite = htmlspecialchars($_POST['activite']) ?: 'néant';
                $prevision = htmlspecialchars($_POST['prevision']) ?: 'néant';

                if (!empty($type) && !empty($lieu) && !empty($id) && !empty($region) && !empty($nom) && !empty($intitule) && !empty($objectif) && !empty($dure) && !empty($date) && !empty($app) && !empty($debutjours) && !empty($debutmois) && !empty($debutannee) && !empty($finjours) && !empty($finmois) && !empty($finannee) && !empty($realisation) && !empty($activite) && !empty($prevision)) {
                    
                    $duree = $dure." ".$date;
                    $debut = $debutjours."/".$debutmois."/".$debutannee; 
                    $fin = $finjours."/".$finmois."/".$finannee; 
                    $result = $this->post->Partenaire($region,$id,$nom,$intitule,$objectif,$duree,$debut,$fin,$app,$realisation,$activite,$prevision);
                    if ($result) {
                        $this->message[] = "Partenaire insérée avec succès.";
                        $post = $this->post->findById($_GET['id']);

                    
                    } else {
                        $this->message[] = "Le partenariat existe déjà pour ce nom.";
                    }
                    // $this->message[] = $objectif;

                } else {
                    $this->message[] = "Tous les champs doivent être remplis.";
                }


              
            }

            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/partenaire.php';
        }

        public function modifpartenaire()
        {
            $nbrnotif = $this->post->numberNotif();

            $idPartenaire = isset($_GET['idpartenaire']) ? intval($_GET['idpartenaire']) : 0;
        
            if ($idPartenaire > 0) {
                $post = $this->post->findByIdpartenaire($idPartenaire); // Récupère l'établissement
                $metier = $this->post->selectPartenaire($idPartenaire); // Récupère les capacités
            }
           if(isset($_POST['partenairemodifier'])){
           
               
          
                $idpartenaire = htmlspecialchars($_POST['idpartenaire']);
                
            
               
                $nom = htmlspecialchars($_POST['nom']) ?: 'néant';
                $intitule = htmlspecialchars($_POST['intitule']) ?: 'néant';
                $objectif = htmlspecialchars($_POST['objectif']) ?: 'néant';
                $duree = htmlspecialchars($_POST['duree']);
                $date = htmlspecialchars($_POST['date']);
                $origineduree = htmlspecialchars($_POST['origineduree']);
 
                $app = htmlspecialchars($_POST['app']) ?: 'néant';
                $originedebut = htmlspecialchars($_POST['originedebut']);
                $originefin = htmlspecialchars($_POST['originefin']);
                $debutjours = htmlspecialchars($_POST['debutjours']);
                $finjours = htmlspecialchars($_POST['finjours']);
                $debutmois = htmlspecialchars($_POST['debutmois']);
                $finmois = htmlspecialchars($_POST['finmois']);
                $debutannee = htmlspecialchars($_POST['debutannee']);
                $finannee = htmlspecialchars($_POST['finannee']);

                $realisation = htmlspecialchars($_POST['realisation']) ?: 'néant';
                $activite = htmlspecialchars($_POST['activite']) ?: 'néant';
                $prevision = htmlspecialchars($_POST['prevision']) ?: 'néant';

                if(!empty($nom) && !empty($intitule) && !empty($objectif) && !empty($app) && !empty($realisation) && !empty($activite) && !empty($prevision) ){
               
                    if(!empty($date) && !empty($duree) ){
                        $dureeexact = $duree ." ".$date;
                    }else{
                        $dureeexact = $origineduree;
                    }
                    if(!empty($debutjours) && !empty($debutmois)  && !empty($debutannee)){
                        $debut = $debutjours ."/".$debutmois."/".$debutannee;  
                    }else{
                        $debut = $originedebut;  
                    }
                    if(!empty($finjours) && !empty($finmois)  && !empty($finannee)){
                        $fin = $finjours ."/".$finmois."/".$finannee;  
                    }else{
                        $fin = $originefin;  
                    }

                    $this->post->modifPartenaire($nom,$intitule,$objectif,$app,$realisation,$activite,$prevision,$dureeexact,$debut,$fin,$idpartenaire);

                    
                    $this->message[]="Modification avec succès";
                    // $this->message[]="hello";
                }

           }
           $mess = $this->message;
    
            require_once("views/modification/partenaire.php");
            
        }


        public function formation(){
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['formation'])){
                $type = htmlspecialchars($_POST['type']) ?: 'néant';
                $id = htmlspecialchars($_POST['id']) ?: 'néant';
                $lieu = htmlspecialchars($_POST['lieu']) ?: 'néant';
                $region = htmlspecialchars($_POST['region']) ?: 'néant';
                $effectif = htmlspecialchars($_POST['effectif']) ?: 'néant';
                $metier = htmlspecialchars($_POST['metier']) ?: 'néant';
                $typeformation = htmlspecialchars($_POST['forma']) ?: 'néant';
                $effecthomme = htmlspecialchars($_POST['effectifhomme']) ?: 'néant';
                $effectfemme = htmlspecialchars($_POST['effectiffemme']) ?: 'néant';
                $datedebut = htmlspecialchars($_POST['datedebut']) ?: 'néant';
                $datefin = htmlspecialchars($_POST['datefin']) ?: 'néant';
                $partenaire = htmlspecialchars($_POST['partenaire']) ?: 'néant';
                
                
                if(!empty($type) && !empty($id) && !empty($lieu) && !empty($region)&& !empty($effectif) && !empty($metier) && !empty($typeformation) && !empty($datedebut) && !empty($datefin) && !empty($effecthomme) && !empty($effectfemme) && !empty($partenaire)){
                    $result = $this->post->Formation($region,$id,$metier,$typeformation,$effectif , $effecthomme, $effectfemme, $datedebut, $datefin,$partenaire);
                    if ($result) {
                        $this->message[] = "Formation insérée avec succès.";
                        $post = $this->post->findById($_GET['id']);

                    
                    } else {
                        $this->message[] = "Formation existe déjà pour cet établissement.";
                    }
                    // $this->message[]=$formation;
                }else{
                    $this->message[]="Veuillez bien remplir le formulaire";
                    

                    
                }
            }

            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/formation.php';
        }

        public function modifformation()
        {
            $nbrnotif = $this->post->numberNotif();

            $idformation = isset($_GET['idformation']) ? intval($_GET['idformation']) : 0;
        
            if ($idformation > 0) {
                $post = $this->post->findByIdformation($idformation); // Récupère l'établissement
                $formation = $this->post->selectFormation($idformation); // Récupère les capacités
            }
           if(isset($_POST['formationmodifier'])){
           
            $id = htmlspecialchars($_POST['id']);
            $metier = htmlspecialchars($_POST['metier']);
            $forma = htmlspecialchars($_POST['forma']);
            $effectif = htmlspecialchars($_POST['effectif']);

            $typeformation = htmlspecialchars($_POST['forma']) ?: 'néant';
            $effecthomme = htmlspecialchars($_POST['effectifhomme']) ?: 'néant';
            $effectfemme = htmlspecialchars($_POST['effectiffemme']) ?: 'néant';
            $datedebut = htmlspecialchars($_POST['datedebut']) ?: 'néant';
            $datefin = htmlspecialchars($_POST['datefin']) ?: 'néant';
            $partenaire = htmlspecialchars($_POST['partenaire']) ?: 'néant';
                
           
           
            
            if (!empty($metier) && !empty($forma) && !empty($effectif)&& !empty($id) && !empty($effecthomme) && !empty($effectfemme) && !empty($datedebut) && !empty($datefin) && !empty($partenaire)){

                $result = $this->post->modifFormation($id,$metier, $forma, $effectif, $effecthomme , $effectfemme, $datefin, $datedebut, $partenaire);
                    if ($result) {
                         

                        $this->message[] = "Formation modifiée avec succès.";
                       
                    }
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/formation.php");
            
        }


         public function afficheformation()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $formation = $this->post->afficheFormation($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require_once 'views/list/listformation.php';
        }

        public function supprimerEtablissement()
        {
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idetablissement'])) {
                $id = intval($_POST['delete_idetablissement']);
        
                if ($id > 0) {
                    if ($this->post->supprimerEtablissement($id)) { 
                        $_SESSION['message'] = "Etablissement supprimé avec succès.";
                        header("Location: ?url=etablissement");
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                require_once("views/modification/etablissement.php");
                exit();
            }
        }

        public function supprimerFormation()
        {
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idformation'])) {
                $id = intval($_POST['delete_idformation']);
        
                if ($id > 0) {
                    if ($this->post->supprimerFormation($id)) { 
                        $_SESSION['message'] = "Formation supprimée avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listformation&id=" . $_GET['id']);
                exit();
            }
        }
        

        public function supprimerActivite(){
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idactivite'])) {
                $id = intval($_POST['delete_idactivite']);
        
                if ($id > 0) {
                    if ($this->post->supprimerActivite($id)) { 
                        $_SESSION['message'] = "Activité supprimé avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listactivite&id=" . $_GET['id']);
                exit();
            }
        }
        

        public function supprimerCapacite(){
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idcapacite'])) {
                $id = intval($_POST['delete_idcapacite']);
        
                if ($id > 0) {
                    if ($this->post->supprimerCapacite($id)) { 
                        $_SESSION['message'] = "Capacité d'accueil supprimé avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listcapacite&id=" . $_GET['id']);
                exit();
            }
        }

        public function supprimerFormateur(){
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idformateur'])) {
                $id = intval($_POST['delete_idformateur']);
        
                if ($id > 0) {
                    if ($this->post->supprimerFormateur($id)) { 
                        $_SESSION['message'] = "Formateur supprimé avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listformateur&id=" . $_GET['id']);
                exit();
            }
        }

        
        public function supprimerMateriel(){
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idmateriel'])) {
                $id = intval($_POST['delete_idmateriel']);
        
                if ($id > 0) {
                    if ($this->post->supprimerMateriel($id)) { 
                        $_SESSION['message'] = "Matériel supprimé avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listmateriel&id=" . $_GET['id']);
                exit();
            }
        }


        public function supprimerMetier(){
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idmetierporteur'])) {
                $id = intval($_POST['delete_idmetierporteur']);
        
                if ($id > 0) {
                    if ($this->post->supprimerMetier($id)) { 
                        $_SESSION['message'] = "Metier porteur supprimé avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listmetierporteur&id=" . $_GET['id']);
                exit();
            }
        }


        public function supprimerObstacle(){
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idobstacle'])) {
                $id = intval($_POST['delete_idobstacle']);
        
                if ($id > 0) {
                    if ($this->post->supprimerObstacle($id)) { 
                        $_SESSION['message'] = "Obstacle supprimé avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listobstacle&id=" . $_GET['id']);
                exit();
            }
        }


        public function supprimerPartenaire(){
            $nbrnotif = $this->post->numberNotif();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idpartenaire'])) {
                $id = intval($_POST['delete_idpartenaire']);
        
                if ($id > 0) {
                    if ($this->post->supprimerPartenaire($id)) { 
                        $_SESSION['message'] = "Partenairesupprimé avec succès.";
                    } else {
                        $_SESSION['error'] = "Erreur lors de la suppression.";
                    }
                } else {
                    $_SESSION['error'] = "ID invalide.";
                }
        
                // 🔹 Rediriger vers la liste mise à jour
                header("Location: ?url=listpartenaire&id=" . $_GET['id']);
                exit();
            }
        }



        public function formateur(){
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['formateur'])){
                $type = htmlspecialchars($_POST['type']) ?: 'néant';
                $id = htmlspecialchars($_POST['id']) ?: 'néant';
                $lieu = htmlspecialchars($_POST['lieu']) ?: 'néant';
                $region = htmlspecialchars($_POST['region']) ?: 'néant';
                $nom = htmlspecialchars($_POST['nom']) ?: 'néant';
                $prenom = htmlspecialchars($_POST['prenom']) ?: 'néant';
                $genre = htmlspecialchars($_POST['genre']) ?: 'néant';
                $immatricule = htmlspecialchars($_POST['immatricule']) ?: 'néant';
                $diplome = htmlspecialchars($_POST['diplome']) ?: 'néant';
                $matiere = htmlspecialchars($_POST['matiere']) ?: 'néant';
                $specialite = htmlspecialchars($_POST['specialite']) ?: 'néant';
                $orange = htmlspecialchars($_POST['orange']) ?: 'néant';
                $airtel = htmlspecialchars($_POST['airtel']) ?: 'néant';
                $telma = htmlspecialchars($_POST['telma']) ?: 'néant';
                $volhor = htmlspecialchars($_POST['volhor']) ?: 'néant';

                if(!empty($type) && !empty($id) && !empty($lieu) && !empty($region)&& !empty($nom) && !empty($prenom) && !empty($genre) && !empty($matiere) && !empty($diplome) && !empty($specialite) && !empty($orange) && !empty($airtel)  && !empty($telma)  && !empty($volhor) && !empty($immatricule)){
                    $result = $this->post->Formateur($region,$id,$nom,$prenom,$genre,$immatricule,$diplome,$matiere,$specialite,$orange,$airtel,$telma,$volhor);
                    if ($result) {
                        $this->message[] = "Formateur insérée avec succès.";
                        $post = $this->post->findById($_GET['id']);

                        
                    } else {
                        $this->message[] = "Formateur existe déjà pour cet établissement.";
                    }
                    // $this->message[]=$formation;
                }else{
                    $this->message[]="tsy feno";
                    

                    
                }
            }

            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/formateur.php';
        }
        public function modifformateur()
        {
            $nbrnotif = $this->post->numberNotif();

            $idformateur = isset($_GET['idformateur']) ? intval($_GET['idformateur']) : 0;
        
            if ($idformateur > 0) {
                $post = $this->post->findByIdformateur($idformateur); // Récupère l'établissement
                $formateur = $this->post->selectFormateur($idformateur); // Récupère les capacités
            }
           if(isset($_POST['formateurmodifier'])){
           
            $id = htmlspecialchars($_POST['id']);
            $nom = htmlspecialchars($_POST['nom']) ?: 'néant';
            $prenom = htmlspecialchars($_POST['prenom']) ?: 'néant';
            $genre = htmlspecialchars($_POST['genre']) ?: 'néant';
            $immatricule = htmlspecialchars($_POST['immatricule']) ?: 'néant';
            $diplome = htmlspecialchars($_POST['diplome']) ?: 'néant';
            $matiere = htmlspecialchars($_POST['matiere']) ?: 'néant';
            $specialite = htmlspecialchars($_POST['specialite']) ?: 'néant';
            $orange = htmlspecialchars($_POST['orange']) ?: 'néant';
            $airtel = htmlspecialchars($_POST['airtel']) ?: 'néant';
            $telma = htmlspecialchars($_POST['telma']) ?: 'néant';
            $volhor = htmlspecialchars($_POST['volhor']) ?: 'néant';

            if (!empty($nom) && !empty($prenom) && !empty($genre)&& !empty($immatricule) && !empty($diplome) && !empty($matiere) && !empty($specialite) && !empty($orange) && !empty($airtel) && !empty($telma) && !empty($volhor) && !empty($id)){

                $result = $this->post->modifFormateur($nom,$prenom,$genre,$immatricule,$diplome,$matiere,$specialite,$orange,$airtel,$telma,$volhor,$id);
                    if ($result) {
                         

                        $this->message[] = "Formateur modifié avec succès.";
                       
                    }
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/formateur.php");
            
        }


         public function afficheformateur()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $formateurs = $this->post->afficheFormateur($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require_once 'views/list/listformateur.php';
        }

        public function materiel(){
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['materiel'])){
                $type = htmlspecialchars($_POST['type']) ?: 'néant';
                $id = htmlspecialchars($_POST['id']) ?: 'néant';
                $lieu = htmlspecialchars($_POST['lieu']) ?: 'néant';
                $region = htmlspecialchars($_POST['region']) ?: 'néant';
                $typemateriel = htmlspecialchars($_POST['typemateriel']) ?: 'néant';
                $designation = htmlspecialchars($_POST['designation']) ?: 'néant';
                $spectech = htmlspecialchars($_POST['spectech']) ?: 'néant';
                $unite = htmlspecialchars($_POST['unite']) ?: 'néant';
                $qtt = htmlspecialchars($_POST['qtt']) ?: 'néant';
                $etat = htmlspecialchars($_POST['etat']) ?: 'néant';
                $observation = htmlspecialchars($_POST['observation']) ?: 'néant';
               

                if(!empty($type) && !empty($id) && !empty($lieu) && !empty($region)&& !empty($typemateriel) && !empty($designation)  && !empty($unite) && !empty($qtt) && !empty($etat) && !empty($observation)){
                
                    $result = $this->post->Materiel($region,$id,$typemateriel,$designation,$spectech,$unite,$qtt,$etat,$observation);
                    if ($result) {
                        $this->message[] = "Matériel insérée avec succès.";
                        $post = $this->post->findById($_GET['id']);

                        
                    } else {
                        $this->message[] = "Formateur existe déjà pour cet établissement.";
                    }
                    // $this->message[]=$formation;
                }else{
                    $this->message[]="tsy feno";
                    

                    
                }
            }

            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/materiel.php';
        }

         public function affichemateriel()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $materiel = $this->post->afficheMateriel($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require_once 'views/list/listmateriel.php';
        }

        
        public function activite(){
            $nbrnotif = $this->post->numberNotif();

            if(isset($_POST['activite'])){
                $type = htmlspecialchars($_POST['type']) ?: 'néant';
                $id = htmlspecialchars($_POST['id']) ?: 'néant';
                $lieu = htmlspecialchars($_POST['lieu']) ?: 'néant';
                $region = htmlspecialchars($_POST['region']) ?: 'néant';
                $typeactivite = htmlspecialchars($_POST['typeactivite']) ?: 'néant';
                $activite = htmlspecialchars($_POST['activite']) ?: 'néant';
                $sousact = htmlspecialchars($_POST['sousact']) ?: 'néant';
                $produit = htmlspecialchars($_POST['produit']) ?: 'néant';
                $compte = htmlspecialchars($_POST['compte']) ?: 'néant';
                $pcop = htmlspecialchars($_POST['pcop']) ?: 'néant';
                $montant = htmlspecialchars($_POST['montant']) ?: 'néant';
                $realise = htmlspecialchars($_POST['realise']) ?: 'néant';
                $actencours = htmlspecialchars($_POST['actencours']) ?: 'néant';
               

                if(!empty($type) && !empty($id) && !empty($lieu) && !empty($region)&& !empty($typeactivite) && !empty($activite) && !empty($sousact)  && !empty($produit) && !empty($compte) && !empty($pcop) && !empty($montant) && !empty($realise) && !empty($actencours)){
                
                    $result = $this->post->Activite($region,$id,$typeactivite,$activite,$sousact,$produit,$compte,$pcop,$montant,$realise,$actencours);
                    if ($result) {
                        $this->message[] = "Activité insérée avec succès.";
                        $post = $this->post->findById($_GET['id']);

                        
                    } else {
                        $this->message[] = "Activité existe déjà pour cet établissement.";
                    }
                    // $this->message[]=$formation;
                }else{
                    $this->message[]="Tous les champs doivent être remplis.";
                    

                    
                }
            }

          

            $mess = $this->message;
            $post = $this->post->findById($_GET['id']);
            require_once 'views/post/activite.php';
        }

        public function genererNotifications() {
            $nbrnotif = $this->post->numberNotif();

            // Récupérer les établissements inactifs depuis le modèle
            $etablissementsInactifs = $this->post->getEtablissementInactif();
            $nbrnotif = $this->post->numberNotif();
            
            // Vérifier si des établissements inactifs ont été trouvés
            if ($etablissementsInactifs) {
                foreach ($etablissementsInactifs as $etab) {
                    $id_etablissement = $etab['id_etablissement'];
                    $message = "L'établissement ID {$id_etablissement} n'a pas ajouté d'activité depuis plus de 2 mois (dernier enregistrement : {$etab['derniere_activite']}).";
                    $this->post->insererNotification($id_etablissement, $message);
                }
            }
        
            // Vérifier si le formulaire a été soumis pour marquer la notification comme lue
            if (isset($_POST['lu']) && isset($_POST['id_notif'])) {
                $id_notif = htmlspecialchars($_POST['id_notif']);
                $lu = 1;
                
                // Appeler la méthode pour marquer la notification comme lue
                $this->post->lunotif($lu, $id_notif);
                // $this->message[] = "Notification marquée comme lue.";
            }
        
            // $unread_count = $this->post->countUnreadNotifications();
            $mess = $this->message;
            require_once('views/notification/notification.php');
        }

        public function index() {
            $nbrnotif = $this->post->numberNotif();

            // Récupérer le nombre de notifications non lues
            // $unread_count = $this->post->countUnreadNotifications();
            // $unread_count = 1;
            $this->message[]="hell";

            $yay = $this->message;
            // Charger la vue et passer les données
            // Passer directement la variable au fichier de vue
            require_once('views/notification/notification.php');
            
        }


        
        
       
        
        public function viewnotification(){
            $nbrnotif = $this->post->numberNotif();

            
            require_once('views/notification/notification.php');

        }

        public function count_unread() {
            $nbrnotif = $this->post->numberNotif();
          
            require_once('views/layouts/header.php');
    
        }
    
        
     
        public function modifactivite()
        {
            $nbrnotif = $this->post->numberNotif();

            $idactivite = isset($_GET['idactivite']) ? intval($_GET['idactivite']) : 0;

            if ($idactivite > 0) {
                $post = $this->post->findByIdactivite($idactivite); 
                $activite = $this->post->selectActivite($idactivite);

            
                if (empty($activite)) {
                    die("Erreur : Aucune activité trouvée pour ID: $idactivite");
                }

                if (!isset($activite['lieu_etablissement'])) {
                    die("Erreur: `lieu_etablissement` n'est pas récupéré !");
                }
            }
           if(isset($_POST['modifier'])){
           
            $id = htmlspecialchars($_POST['id']) ?: 'néant';
            $act =  htmlspecialchars($_POST['test']) ?: 'néant';
            $sous =  htmlspecialchars($_POST['sous']) ?: 'néant';
            $prod =  htmlspecialchars($_POST['prod']) ?: 'néant';
            $type =  htmlspecialchars($_POST['type']) ?: 'néant';
            $compte =  htmlspecialchars($_POST['compte']) ?: 'néant';
            $libelle =  htmlspecialchars($_POST['libelle']) ?: 'néant';
            $montant =  htmlspecialchars($_POST['montant']) ?: 'néant';
            $realise =  htmlspecialchars($_POST['realise']) ?: 'néant';
            $encours =  htmlspecialchars($_POST['encours']) ?: 'néant';

            if (!empty($id) && !empty($act) && !empty($sous) && !empty($prod) && !empty($type) && !empty($compte) && !empty($libelle) && !empty($montant) && !empty($realise) && !empty($encours)){

                

                $result = $this->post->modifActivite(
                    $type,
                    $act, 
                    $sous, 
                    $prod,
                    $compte, 
                    $libelle,
                    $montant,
                    $realise, 
                    $encours,
                    $id);
                if ($result) {
                     

                    $this->message[] = "Activité modifié avec succès.";
                   
                }
                       
            }else{
                $this->message[]="apfjpty";

            }
           }
           $mess = $this->message;
    
            require_once("views/modification/activite.php");
            
        }

        public function afficheactivite()
        {
            $nbrnotif = $this->post->numberNotif();

            // Vérifier si l'id est passé dans l'URL
            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $activite = $this->post->afficheActivite($idEtablissement);  // Récupérer les capacités d'accueil
            }
    
            // Passer les données à la vue
            require 'views/list/listactivite.php';
 
            
        }

        
        public function detail()
        {
            $nbrnotif = $this->post->numberNotif();

            $idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
            // Si l'ID est valide, récupérer les informations de l'établissement et ses capacités
            if ($idEtablissement > 0) {
                $post = $this->post->findById($idEtablissement);  // Récupérer l'établissement par son ID
                $activite = $this->post->afficheActivite($idEtablissement);  // Récupérer les capacités d'accueil
                $materiel = $this->post->afficheMateriel($idEtablissement);  // Récupérer les capacités d'accueil
            
                $capacites = $this->post->afficheCapacite($idEtablissement);  // Récupérer les capacités d'accueil
                $obstacle = $this->post->afficheObstacle($idEtablissement);  // Récupérer les capacités d'accueil
                $partenaire = $this->post->affichePartenaire($idEtablissement);  // Récupérer les capacités d'accueil
                $formation = $this->post->afficheFormation($idEtablissement);  // Récupérer les capacités d'accueil
                $formateurs = $this->post->afficheFormateur($idEtablissement);  // Récupérer les capacités d'accueil
                
                $metier = $this->post->afficheMetier($idEtablissement);  // Récupérer les capacités d'accueil
            
            
            }
            require 'views/post/detail.php';

        }

        public function regiondetail()
        {
            
            $nbrnotif = $this->post->numberNotif();

                if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                    $id_region = intval($_GET['id']);
                    $data = $this->post->getRegionWithEtablissements($id_region);
        
                    if ($data) {
                        $nom_region = $data['nom_region'];
                        $etablissements = $data['etablissements'];
                        require 'views/post/regiondetail.php';
                    } else {
                        echo "Région introuvable.";
                    }
                } else {
                    echo "ID de région invalide.";
                }
            
           

        }

        public function typeetablissement()
        {
            
            $nbrnotif = $this->post->numberNotif();

                if (isset($_GET['type']) && is_numeric($_GET['type'])) {
                    $id_region = intval($_GET['type']);
                    $data = $this->post->getTypeEtab($type_etablissement);
        
                    if ($data) {
                        // $type_etab = $data['type_etablissement'];
                        // $nom_region = $data['nom_region'];
                        // $etablissements = $data['etablissements'];
                        require 'views/post/typedetail.php';
                    } else {
                        // echo "Région introuvable.";
                    }
                } else {
                    echo "ID de etablissement invalide.";
                }
            
           

        }
                        
        
        
        public function head(){
            $nbrnotif = $this->post->numberNotif();

            require 'views/layouts/head.php' ;
        }

        public function test()
        {
            $nbrnotif = $this->post->numberNotif();

            $titre = "Page de Test";
            require_once 'views/page/test.php';
        }


    }

    


?>