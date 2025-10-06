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
    $titre = "Modification des activités";
     require 'views/layouts/head.php';
?>


<?php if ($post): ?>

    <section class="modification">
        <div class="modification-container">
        <form action="" method="post" class="modification-container-form">
                <h1 class="modification-container-title">Modification de la formation éxistante</h1>
               
                <input type="hidden" name="id" value = "<?php echo html_entity_decode($post['id_formation'],ENT_QUOTES,'UTF-8' ); ?>" >
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Metiers:</label><br>
                    <input type="text" class="" id="pwd" value = "<?php echo html_entity_decode($post['metier'],ENT_QUOTES,'UTF-8' ); ?>" name="metier">
                    
                </div>
                    
                <div class="modification-container-form-bloc">
                    <label for="" class="form-label">Type de formation</label>
                    <div class="">
                    
                        <select class="" name="forma" >
                                
                                <option> <?php echo html_entity_decode($post['type_formation'],ENT_QUOTES,'UTF-8' ); ?></option>       
                        
                                <option value="AMB">AMB</option>
                                <option value="FPI">FPI</option>
                                <option value="FPQ">FPQ</option>
                                <option value="Masse">Masse</option>
                                
                        </select>
                       
                    </div>
                </div>


                
              
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Effectif des apprenants prévu:</label><br>
                    <input type="number" class="" id="pwd" name="effectif" value = "<?php echo html_entity_decode($post['prevision_effectif'],ENT_QUOTES,'UTF-8' ); ?>" >
                </div>
                
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Réalisation :</label><br>
                    <div class=" modification-realisation">
                        <div>
                            <label for="">Homme</label><br>
                            <input type="number" class="" id="pwd" name="effectifhomme" value = "<?php echo html_entity_decode($post['realisation_homme'],ENT_QUOTES,'UTF-8' ); ?>" >
                        </div>
                        <div>
                            <label for="">Femme</label><br>

                            <input type="number" class="" id="pwd" name="effectiffemme" value = "<?php echo html_entity_decode($post['realisation_femme'],ENT_QUOTES,'UTF-8' ); ?>" >
                        </div>
                    </div>
                </div>
                <div class="insert-element-form-bloc ">
                    <h5>Date de formation</h5>
                    <div class="modification-realisation">
                        <div >

                            <label for="">Debut</label><br>
                            <input type="date" name="datedebut" id="" value = "<?php echo html_entity_decode($post['date_debut'],ENT_QUOTES,'UTF-8' ); ?>">
                        </div>
                        <div>
                            <label for="">Fin</label><br>
                            <input type="date" name="datefin" id="" value = "<?php echo html_entity_decode($post['date_fin'],ENT_QUOTES,'UTF-8' ); ?>">
                        </div>
                    </div>
                </div>
                
                <div class="insert-element-form-bloc">
                    <label for="pwd" class="">Partenaire:</label><br>
                    <input type="text" class="" id="pwd" name="partenaire" value = "<?php echo html_entity_decode($post['partenaire'],ENT_QUOTES,'UTF-8' ); ?>">
                </div>
               
                
                <?php

                if($mess){ ?>
                <?php foreach($mess as $message) { ?>
                        <h3><?php echo $message ?></h3>
                        <?php } ?>
                <?php } 
                ?>

                <div class="modification-container-form-bouton">
          
                    <button type="submit" class="btn btn-primary" name="formationmodifier">Modifier</button>
                    <a href="?url=listformation&id=<?= $post['id_etablissement']?>" class="color:blue;">
                        <div>

                            Retour
                        </div>
                    </a>

                </div>
            </form>
            </div>
   


   </section>
       <?php endif; ?>