<?php
    session_start();
    // Empêcher la mise en cache de cette page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['immatricule'])) {
    // Si la session n'existe pas, rediriger vers la page de connexion
    header('Location: index.php?url=connexion');
    exit();
}
?>

<?php

// Les variables GET (par exemple pour filtrer)
$type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : '';
$lieu = isset($_GET['lieu']) ? htmlspecialchars($_GET['lieu']) : '';
$region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : '';
$idPartenaire = isset($_GET['idpartenaire']) ? intval($_GET['idpartenaire']) : 0;


?>

<?php
    $titre = "Modification partenariat";
     require 'views/layouts/head.php';
?>


<?php if ($post): ?>

    <section class="modification">
        <div class="modification-container">
            <form action="" method="post" class="modification-container-form">
                <h1 class="modification-container-title">Modification partenariat</h1>

                <input type="hidden" name="idpartenaire" value="<?php echo html_entity_decode($post['id_partenaire']) ?>" >

                <div class="modification-container-form-bloc">
                    <label for="nom">Nom partenaire</label><br>
                    <input type="text" class="" id="nom" value="<?php echo html_entity_decode($post['nom_partenaire']) ?>" name="nom">
                </div>
                <div class="modification-container-form-bloc">
                        <label for="nom">Intitulé du projet</label><br>
                        <input type="text" class="" id="nom" value="<?php echo html_entity_decode($post['intitule_partenaire']) ?>" name="intitule">
                    </div>
                    <div class="modification-container-form-bloc">
                        <label for="email">Objectif du partenariat</label><br>
                        <input type="text" class="" id="text" value="<?php echo html_entity_decode($post['objectif_partenaire']) ?>" name="objectif">
                    </div>
                
                    <div class="modification-container-form-bloc">
                        <label for="email">Durée du partenariat ( <?php echo html_entity_decode($post['duree_partenaire']) ?> ) </label><br>
                        <h6>(Ne remplis pas s'il n'y a pas modification)</h6>

                        <div >            
                                <input type="number" name="duree" id="">
                
                                <input type="hidden" name="origineduree" value="<?php echo html_entity_decode($post['duree_partenaire']) ?>"">
                                <select name="date" id="">
                                    <option value="></option>
                                    <option value="jours">Jours</option>
                                    <option value="semaines">Semaines</option>
                                    <option value="mois">Mois</option>
                                    <option value="annee">Ans</option>
                                </select>
                 
                        </div>
                           
                        
                        
                            
                    </div>
                            <div class="modification-container-form-bloc">
                        <label for="email">Appréciation</label><br>
                                <input type="text" name="app" id="" value="<?php echo html_entity_decode($post['app']) ?>">
                            </div>
                    <div class="modification-container-form-bloc">
                        <div class="insert-date-flex">
                            <div>
                            <input type="hidden" name="originedebut" value="<?php echo html_entity_decode($post['debut_partenaire']) ?>">
                                <label for="email">Début du partenariat ( <?php echo html_entity_decode($post['debut_partenaire']) ?> )</label><br>
                                <h6>(Ne remplis pas s'il n'y a pas modification)</h6>
                                <div class="debut-date">
                                    <input type="number" name="debutjours"  id="">
                                   <select name="debutmois" id="">
                                    <option value=""></option>
                                    <option value="01">Janvier</option>
                                    <option value="02">Février</option>
                                    <option value="03">Mars</option>
                                    <option value="04">Avril</option>
                                    <option value="05">Mai</option>
                                    <option value="06">Juin</option>
                                    <option value="07">Juillet</option>
                                    <option value="08">Août</option>
                                    <option value="09">Septembre</option>
                                    <option value="10">Octobre</option>
                                    <option value="11">Novembre</option>
                                    <option value="12">Décembre</option>
                                   </select>
                                    <input type="number" name="debutannee" id="">
                                </div>
                        
                            </div>
                            <div>
                                <label for="email">Fin du partenariat ( <?php echo html_entity_decode($post['fin_partenaire']) ?> )</label><br>
                            <input type="hidden" name="originefin" value="<?php echo html_entity_decode($post['fin_partenaire']) ?>">

                                <h6>(Ne remplis pas s'il n'y a pas modification)</h6>

                                <div class="debut-date">
                                    <input type="number" name="finjours" id="">
                                    <select name="finmois" id="">
                                    <option value=""></option>
                                    <option value="01">Janvier</option>
                                    <option value="02">Février</option>
                                    <option value="03">Mars</option>
                                    <option value="04">Avril</option>
                                    <option value="05">Mai</option>
                                    <option value="06">Juin</option>
                                    <option value="07">Juillet</option>
                                    <option value="08">Août</option>
                                    <option value="09">Septembre</option>
                                    <option value="10">Octobre</option>
                                    <option value="11">Novembre</option>
                                    <option value="12">Décembre</option>
                                   </select>
                                    <input type="number" name="finannee" id="">
                                </div>
                            </div>
                         </div>
                    </div>
                    <div class="modification-container-form-bloc">
                        <label for="nom">Réalisation</label><br>
                        <input type="text" class="" id="nom" value="<?php echo html_entity_decode($post['realisation']) ?>" name="realisation">
                    </div>
                    <div class="modification-container-form-bloc">
                        <label for="nom">Activité en cours</label><br>
                        <input type="text" class="" id="nom" value="<?php echo html_entity_decode($post['actencours']) ?>" name="activite">
                    </div>
                    <div class="modification-container-form-bloc">
                        <label for="nom">Prévision</label><br>
                        <input type="number" class="" id="nom" value="<?php echo html_entity_decode($post['prevision']) ?>" name="prevision">
                    </div>
                <?php
                if ($mess) { 
                    foreach ($mess as $message) { 
                        echo "<h3>$message</h3>";
                    } 
                }
                ?>
                    <div class="modification-container-form-bouton">
          
                
                        <button type="submit" class="btn btn-primary" name="partenairemodifier">Modifier</button>
                        <a href="?url=listpartenaire&id=<?= $post['id_etablissement']?>" class="color:blue;">
                            <div>

                                Retour
                            </div>
                        </a>
            
                    </div>
            
            
           
        </div>


        </div>
   


   </section>
<?php endif; ?>

