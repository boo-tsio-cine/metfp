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

$titre = "Modification des matériels";
require 'views/layouts/head.php';
?>


<?php if ($post): ?>
    <section class="modification">
        <div class="modification-container">
    
            <!-- <h4 class="modif-info-container-detail"><?php echo html_entity_decode($post['id_materiel'],ENT_QUOTES,'UTF-8' ) . " et " . html_entity_decode($post['id_etablissement'], ENT_QUOTES,'UTF-8'); ?></h4> -->
            <form action="" method="post" class="modification-container-form">
                <h1 class="modification-container-title">Modification matériels</h1>
            <div class="modification-container-form-bloc">
            <input type="hidden" class="form-control" id="pwd" value="<?php echo htmlspecialchars($post['id_materiel']); ?>"name="id"> 
            <input type="hidden" class="form-control" id="pwd" value="<?php echo htmlspecialchars($post['id_region']); ?>"name="idr">
            <input type="hidden" class="form-control" id="pwd" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>"name="ide">

            <div class="modification-container-form-bloc">
        
            <label for="typemateriel">Type de matériel</label><br>
            <select name="typemateriel" id="typemateriel" class="">
                <option value=""><?php echo htmlspecialchars($post['type_materiel'], ENT_QUOTES, 'UTF-8'); ?></option>
                <option value="rpi">RPI</option>
                <option value="fce">FCE</option>
            </select>
        </div>

            <div class="modification-container-form-bloc">
                <label for="designation">Designation</label><br>
                <input type="text" class="" id="" name="designation" 
                    value="<?php echo htmlspecialchars($post['designation_materiel'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="modification-container-form-bloc">
                <label for="spectech">Spécification technique</label><br>
                <input type="text" class="" id="spectech" name="spectech" 
                    value="<?php echo htmlspecialchars($post['specification_technique_materiel'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="modification-container-form-bloc">
                <label for="unite">Unité</label><br>
                <input type="text" class="" id="unite" name="unite" 
                    value="<?php echo htmlspecialchars($post['unite_materiel'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="modification-container-form-bloc">
                <label for="qtt">Quantité</label><br>
                <input type="number" class="" id="qtt" name="qtt" 
                    value="<?php echo htmlspecialchars($post['quantite_materiel'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="modification-container-form-bloc">
                <label for="etat">État du matériel</label><br>
                <input type="text" class="" id="etat" name="etat" 
                    value="<?php echo htmlspecialchars($post['etat_materiel'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="modification-container-form-bloc">
                <label for="observation">Observation</label><br>
                <input type="text" class="" id="observation" name="observation" 
                    value="<?php echo htmlspecialchars($post['observations_materiel'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
               
            <?php
            if ($mess) { 
                foreach ($mess as $message) { 
                    echo "<h3>$message</h3>";
                } 
            }
            ?>
            
                        <button type="submit" class="btn btn-primary" name="materielmodifier">Modifier</button>
                        <a href="?url=listmateriel&id=<?= $post['id_etablissement']?>" class="color:blue;">
                    retour
                    </a>
                
            </form>

            
            
        </div>
        
    </section>
    
    <?php else: ?>
        <p>Aucun établissement trouvé pour cet ID.</p>
    <?php endif; ?>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
