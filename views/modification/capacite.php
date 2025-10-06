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
    $titre = "Modification des capacités";
?>
<?php require 'views/layouts/head.php'; ?>



<?php if ($post): ?>

    <section class="modification">
        <div class="modification-container">
      
            
            <form method="post" class="modification-container-form">
            <h1 class="modification-container-title">Modification capacité d'acceuil</h1>
            <input type="hidden" id="lieu" name="idc" class="" 
                            value="<?php echo htmlspecialchars($capacites['id_capacite']); ?>">
               <div class="modification-container-form-bloc">
               
                    <label for="lieu" class="">Nom Salle</label><br>
                   
                        <input type="text" id="lieu" name="nom" class="" 
                            value="<?php echo htmlspecialchars($capacites['nom_salle']); ?>">
               </div>
      
                <div class="modification-container-form-bloc">
                    <label for="lieu" class="">Utilisation Salle</label><br>
                    
                        <input type="text" id="lieu" name="utilisation" class="" 
                            value="<?php echo htmlspecialchars($post['utilisation_salle']); ?>" >
                </div>
                <div class="modification-container-form-bloc">
                    <label for="type" class="">État</label><br>
                    
                        <input type="text" id="type" name="etat" class="" 
                            value="<?php echo htmlspecialchars($post['etat']); ?>" >
                </div>
            
                
                <div class="modification-container-form-bloc">
                    <label for="lieu" class="">Hauteur Salle</label><br>
                    
                        <input type="text" id="lieu" name="hauteur" class="" 
                            value="<?php echo htmlspecialchars($post['hauteur_salle']); ?>" >
                </div>
                <div class="modification-container-form-bloc">
                    <label for="lieu" class="">Largeur Salle</label><br>
                    
                        <input type="text" id="lieu" name="largeur" class="" 
                            value="<?php echo htmlspecialchars($post['largeur_salle']); ?>" >
                </div>
                <div class="modification-container-form-bloc">
                    <label for="lieu" class="">Longueur Salle</label><br>
                    
                        <input type="text" id="lieu" name="longueur" class="" 
                            value="<?php echo htmlspecialchars($post['longueur_salle']); ?>" >
                </div>
                <div class="modification-container-form-bloc">
                    <label for="lieu" class="">Effectif Salle</label><br>
                    
                        <input type="text" id="lieu" name="effectif" class="" 
                            value="<?php echo htmlspecialchars($post['effectif_salle']); ?>" >
                </div>
                <input type="hidden" id="lieu" name="idetablissement" class="" 
                            value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
              
            <?php
            if ($mess) { 
                foreach ($mess as $message) { 
                    echo "<h3>$message</h3>";
                } 
            }
            ?>
                     <div class="modification-container-form-bouton">

                        <button type="submit" class="btn btn-primary" name="capacitemodifier">Modifier</button>
                        <a href="?url=listcapacite&id=<?= $post['id_etablissement']?>" class="color:blue;">
                        <div>

                            Retour
                        </div>
                        </a>
                    </div>
            </form>
            </div>
   


   </section>
       <?php endif; ?>
