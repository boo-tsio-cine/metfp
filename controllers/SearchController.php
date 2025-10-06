<?php
require_once 'models/Search.php';
require_once 'models/Etablissement.php';
require_once 'controllers/Controller.php';
require_once 'models/Model.php';


// ATo no miantso ny model
    class SearchController extends Controler
    {

        // MODELS
        private $search;
        private $etab;
        private $results = [];

     
        
        public function __construct()
        {
            $this->search = new Search();
            $this->etab = new Etablissement();
           
        }

        public function recherche()
        {
            $nbrnotif = $this->etab->numberNotif();

            $results = [];
            if (isset($_POST['search'])) {
                $search = htmlspecialchars($_POST['keyword']); // Sécuriser l'entrée utilisateur
                if (!empty($search)) {
                    $results = $this->search->searchKeyword($search); // Appeler la méthode du modèle

                    // header("Location:views/post/recherche.php"); 

                
                }
            }
        
            require 'views/post/recherche.php'; // Charger la vue
            // require_once 'views/layouts/header.php';
        }
        
        public function detailrecherche()
        {
            $nbrnotif = $this->etab->numberNotif();

            if (!isset($_GET['id']) || !isset($_GET['source'])) {
                die('ID ou source manquant.');
            }
        
            $id = intval($_GET['id']); // Sécurisation de l’ID
            $source = htmlspecialchars($_GET['source']); // Sécurisation de la source
        
            // Appel au modèle pour récupérer les détails
            $detail = $this->search->getDetailById($source, $id);
        
            // Vérifier si un détail a été trouvé
            if (!$detail) {
                die("Aucun détail trouvé pour cet élément.");
            }
        
            require 'views/recherche/searchdetail.php';
        }
        
        
       

    }
?>