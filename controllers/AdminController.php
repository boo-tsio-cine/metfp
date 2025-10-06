<?php
require_once 'models/Admin.php';
require_once 'controllers/Controller.php';
require_once 'models/Model.php';


// ATo no miantso ny model
    class AdminController extends Controler
    {

        // MODELS
        private $admin;
        private $message = [];
        private $niv1 = [];
        private $section = [];
     
        
        public function __construct()
        {
            
            $this->admin = new Admin;
           
        }


        public function connexion(){

            $mess = []; 

            if(isset($_POST['connexion'])){
                $this->traiterconnexion();
               
            }
   
            require_once 'views/connexion/connexion.php' ;
        }

        public function bienvenue(){
  
            require_once 'views/bienvenue/bienvenue.php' ;
        }

        public function traiterconnexion(){
            if($_SERVER['REQUEST_METHOD']=='POST'){
                $immatricule = $_POST['immatricule'];
                $mdp = $_POST['mdp'];
                // Vérifier les identifiants dans la base de données
                $utilisateur = $this->admin->verifierConnexion($immatricule, $mdp);
                if ($utilisateur) {

                    session_start();  // S'assurer que la session est démarrée

                    // Enregistrer les informations de l'utilisateur dans la session
                    $_SESSION['immatricule'] = $utilisateur['immatricule'];
                    $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur']; 
                    $_SESSION['utilisateur_connecte'] = true; // Statut connecté

                    // Si la connexion est réussie, rediriger vers une page sécurisée (par exemple : tableau de bord)


                    header('Location: index.php?url=etablissement');
                    exit();
                } else {
                    // Si l'immatricule ou le mot de passe est incorrect
                    $this->message[] = "Identifiants incorrects.";
                }
            }
            $mess=$this->message;
            require_once 'views/connexion/connexion.php' ;
        }
        

        public function inscription(){
            if(isset($_POST['inscr'])){
                $nom = htmlspecialchars($_POST['nom']);
                $prenom = htmlspecialchars($_POST['prenom']);
                $immatricule = htmlspecialchars($_POST['immatricule']);
                $departement = htmlspecialchars($_POST['departement']);
                $numberphone = htmlspecialchars($_POST['numberphone']);
                $pass = htmlspecialchars($_POST['pass']);
                $validpass = htmlspecialchars($_POST['validpass']);

                if(!empty($nom) && !empty($prenom) && !empty($immatricule) && !empty($departement) && !empty($numberphone) && !empty($pass) && !empty($validpass)){
                    if($pass === $validpass){
                        // Vérifie si l'immatricule existe déjà
                        if ($this->admin->Verifyuser($immatricule)) {
                            $this->message[] = "L'immatricule existe déjà.";
                        } else {
                            // Inscrit l'utilisateur si l'immatricule est unique
                            $this->admin->Inscription($nom, $prenom, $immatricule, $departement, $numberphone, $validpass);
                            $this->message[] = "Vous êtes inscrit.";
                        }
                    }else{
                        $this->message[] = "Vos mots de passes ne sont plus identiques";
                        
                    }
                    
                }else{
                    
                    $this->message[] = "Veuillez bien remplir la formulaire ";
                }
            }
            $mess=$this->message;
            require_once("views/connexion/inscription.php");
        }

        public function deconnexion(){

       
            
            require_once 'views/connexion/deconnexion.php' ;
        }
    }
?>