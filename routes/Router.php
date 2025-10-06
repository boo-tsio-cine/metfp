<!-- ity no hatao voalohany -->
<?php

require_once 'controllers/HomeController.php';
require_once 'controllers/AdminController.php';
require_once 'controllers/ContactController.php';
require_once 'controllers/EtablissementController.php';
require_once 'controllers/SearchController.php';

class Router
{

    //CONTROLLER//
    private $home;
    private $contact;
    private $admin;
    private $post;
    private $search;

    public function __construct()
    {
        $this->home = new HomeController;
        $this->contact = new ContactController;
        $this->admin = new AdminController;
        $this->post = new EtablissementController;
        $this->search = new SearchController;
        // echo "start";
    }



    public function start()
    {
   
        //raha mampiasa method static eto dia tsy voaantso mihitsy ilay HomeController io
        if (isset($_GET['url']))
        {
            switch($_GET['url']){
                case 'home':
                    $this->home->home();
                    break;

                case 'test':
                    // Vérifie si l'utilisateur est connecté
                    if (!isset($_SESSION['user_id'])) {
                        header('Location: index.php?url=connexion');
                        exit();
                    }
                    $this->post->test();
                    break;

                case 'headtest':
                            // $this->post->afficheregion();
                          
                    $this->post->headtest();
                    break; 

                case 'etablissement':
                    // $this->post->afficheregion();
                  
                    $this->post->afficheetablissement();
                    break;   
                        
                // case 'notifications':
                //         // $this->post->afficheregion();
                  
                //     $this->post->shownotification();
                //     break;  
                
                case 'notifications' :
                    $this->post->genererNotifications();
                    $this->post->index();
                    break;
                
           
                
                case 'insereretablissement':
                    $this->post->insereretablissement();
                    break;

               

                 case 'modifier':
                    $this->post->modify();
                    break;
        
                case 'detail':
                    $this->post->detail();
                     break;
                
                     case 'regiondetail':
                        $this->post->regiondetail();
                         break;
                    
                         case 'typeetablissement':
                            $this->post->typeetablissement();
                             break;

                case 'capacite':
                    $this->post->inserercapacite();
                    break;

                case 'listcapacite':
                    $this->post->affichecapacite();
                    break; 

                case 'modifieretablissement':
                    $this->post->modifetablissement();
                    break;
                
                case 'modifiercapacite':
                    $this->post->modifcapacite();
                    break;

                case 'modifiermetier':
                    $this->post->modifmetier();
                    break;
                
                case 'modifierobstacle':
                    $this->post->modifobstacle();
                    break;

                case 'modifiermateriel':
                    $this->post->modifmateriel();
                    break; 
                    
                case 'modifierpartenaire':
                    $this->post->modifpartenaire();
                    break; 

                case 'modifierformation':
                    $this->post->modifformation();
                    break; 

                case 'modifierformateur':
                    $this->post->modifformateur();
                    break;  

                case 'modifieractivite':
                    $this->post->modifactivite();
                    break;
                
                case 'metierporteur':
                    $this->post->metierporteur();
                    break;

                case 'listmetierporteur':
                    $this->post->affichemetierporteur();
                    break;

                case 'headermodif':
                    $this->post->headermodif();
                    break;

                case 'head':
                    $this->post->head();
                    break;   
    
                case 'obstacle':
                    $this->post->obstacle();
                    break;

                case 'listobstacle':
                    $this->post->afficheobstacle();
                    break;
                
                case 'partenaire':
                    $this->post->partenaire();
                    break;

                case 'listpartenaire':
                    $this->post->affichepartenaire();
                    break;
                
                case 'formation':
                    $this->post->formation();
                    break;

                case 'listformation':
                    $this->post->afficheformation();
                    break;

                case 'supprimerEtablissement':
                    $this->post->supprimerEtablissement();
                    break;
                        

                case 'supprimerFormation':
                    $this->post->supprimerFormation();
                    break;
                    
                case 'supprimerActivite':
                    $this->post->supprimerActivite();
                    break;
                
                case 'supprimerCapacite':
                    $this->post->supprimerCapacite();
                    break;
            
                case 'supprimerFormateur':
                    $this->post->supprimerFormateur();
                    break;
                
                case 'supprimerMateriel':
                    $this->post->supprimerMateriel();
                    break;
                           
                case 'supprimerMetier':
                    $this->post->supprimerMetier();
                    break;
                
                case 'supprimerObstacle':
                    $this->post->supprimerObstacle();
                    break;
                           

                case 'supprimerPartenaire':
                    $this->post->supprimerPartenaire();
                    break;
                           

                case 'formateur':
                    $this->post->formateur();
                    break;

                case 'listformateur':
                    $this->post->afficheformateur();
                    break;
                
                case 'materiel':
                    $this->post->materiel();
                    break;
    
                case 'listmateriel':
                    $this->post->affichemateriel();
                    break;
                    
                case 'activite':
                    $this->post->activite();
                    break;
        
                case 'listactivite':
                    $this->post->afficheactivite();
                    break;
                

                
                
                case 'connexion';
                    $this->admin->connexion();
                    break;
                
                case 'login':
                    $this->admin->handleConnexion();
                    break;

                case 'logout':
                    session_destroy();
                    header('Location: index.php?url=connexion');
                    break;
                    
                case 'inscription';
                    $this->admin->inscription();
                    break;
                
                case 'bienvenue';
                    $this->admin->bienvenue();
                    break;

                case 'deconnexion';
                    $this->admin->deconnexion();
                    break;

         
                       
                case 'recherche':
                    $this->search->recherche();
                    break;
                
                case 'detailrecherche':
                    $this->search->detailrecherche();
                    break;

                default:
                    $this->home->page_not_found();
            }
        }else{
            // PAGE D' ACCUEIL
            $this->admin->connexion();
        }
    }
}