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
            <form class="container modif-info-container-form" method="POST">
            <h1 class="modification-container-title">Modifier obstacle</h1>
                  
                    <input type="hidden" name="ide" value="<?php echo html_entity_decode($post['id_etablissement'], ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="idr" value="<?php echo html_entity_decode($post['id_region'], ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="ido" value="<?php echo html_entity_decode($post['id_obstacle'], ENT_QUOTES, 'UTF-8'); ?>">
              
                <div class="modification-container-form-bloc">
                    <label for="nom">Problème rencontrée</label><br>
                 
                    <textarea name="probleme"><?php echo html_entity_decode($post['probleme'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="modification-container-form-bloc">
                    <label for="nom">Solution proposée</label><br>
                  
                    <textarea name="solution"><?php echo html_entity_decode($post['solution'], ENT_QUOTES, 'UTF-8'); ?></textarea>

                </div>
                 
                <?php

                if($mess){ ?>
                <?php foreach($mess as $message) { ?>
                        <h3><?php echo $message ?></h3>
                        <?php } ?>
                <?php } 
                ?>
                <div class="modification-container-form-bouton">

                    <button type="submit" class="btn btn-primary" name="obstaclesmodifier">Modifier</button>
                    <a href="?url=listobstacle&id=<?= $post['id_etablissement']?>" class="color:blue;">
                    <div>

                         Retour
                    </div>
                    </a>
                </div>
            </form>
            </div>
   


    </section>
            <?php else: ?>
            <p>Aucune activité trouvée.</p>
             <?php endif; ?>
