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
$titre = "Insertion d'établissement";
require_once 'views/layouts/header.php';
// var_dump($mess);
 ?>

<section class="insert-etablissement">

<!-- <a href="?url=etablissement" class="link">Insertion</a> -->


    <div class="insert-etablissement-container">
    
        <h1 class=" text-center ">Insérer un nouveau établissement</h1>
        <a href="?url=etablissement" class="">Retour</a>
        <form action="" class="insert-etablissement-container-post" method="POST">
                
            <div class="mb-3 mt-3">
                <label for="" class="form-label">Type de l'établissement : </label>
                <input type="text" class="form-control" id="" value="<?php
                if(!empty($_POST['type'])) echo htmlspecialchars($_POST['type'])
                ?>" placeholder="Enter le type de l'établissement" name="type">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Lieu de l'établissement :</label>
                <input type="text" class="form-control" id="pwd" value="<?php
                if(!empty($_POST['lieu'])) echo htmlspecialchars($_POST['lieu'])
            ?>" placeholder="Enter lieu de l'établissement" name="lieu" class="insert-etablissement-container-post-input">
            </div>
           
            <div class="mb-3">

                <label for="pwd" class="form-label">Région de l'établissement :</label> <br>
                <select name="region" id="region" class="insert-etablissement-container-post-select">
                    <?php foreach ($regions as $region): ?>
                        <option value="<?php echo $region['id_region']; ?>" class="insert-etablissement-container-post-select-option">
                            <?php echo htmlspecialchars($region['nom_region']); ?>
                        </option>
                    <?php endforeach; ?>
                 </select>

              
              
            </div>
            
                    <?php

                    if($mess){ ?>
                        <?php foreach($mess as $message) { ?>
                                <i><?php echo $message ?></i> <br>
                                <?php } ?>
                        <?php } 
                    ?>

            <button type="submit" class="insert-etablissement-container-post-button" name="btn-create">
            Enregistrer
                
            </button>
        </form>
    
    </div>
</section>



<!-- <?php require_once 'views/layouts/footer.php' ?> -->