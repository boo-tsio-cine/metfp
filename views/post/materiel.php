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

require 'views/layouts/headerparam.php';


?>

<div class="insert">

     
<div class="insert-element">
            <h2 class="insert-element-title">Insertion du matériel</h2>
            <h4 class="insert-element-sous"><?php echo($post['type_etablissement']." ".$post['lieu_etablissement']) ?></h4>
            <form class="insert-element-form" method="POST">
                <input type="hidden" name="type" value="<?php echo($post['type_etablissement'])?>">
                <input type="hidden" name="id" value="<?php echo($post['id_etablissement'])?>">
                <input type="hidden" name="lieu" value="<?php echo($post['lieu_etablissement'])?>">
                <input type="hidden" name="region" value="<?php echo($post['id_region'])?>">
                <div class="insert-element-form-bloc">
                        <label for="nom">Type de matériel</label><br>
                        <select name="typemateriel" id="" class="insert-element-form-bloc-select">
                                    <option value=""></option>
                                    <option value="rpi">RPI</option>
                                    <option value="fce">FCE</option>
                                    
                                </select>
                   
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Designation</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez l'intitulé du projet" name="designation">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="email">Specicication technique</label><br>
                        <input type="text" class="" id="text" placeholder="Entrer l'objectif" name="spectech">
                    </div>
                
                    <div class="insert-element-form-bloc">
                        <label for="email">Unité</label><br>
                        <input type="text" name="unite" id="" class="" id="text" placeholder="Entrer l'unité">
                    </div>
                    <div class="insert-element-form-bloc">
                    <label for="email">Quantité</label>
                    <br>    <input type="number" name="qtt" id="" class="" id="text" placeholder="Entrer le quantité">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Etat du matériel</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez l'état du matériel" name="etat">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Ovservation</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez l'observation" name="observation">
                    </div>
                    
                <?php

                if($mess){ ?>
                <?php foreach($mess as $message) { ?>
                        <h3><?php echo $message ?></h3>
                        <?php } ?>
                <?php } 
                ?>
                <button type="submit" class="btn btn-primary" name="materiel">Envoyer</button>
            </form>
        </div>


    
    </div>


    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
 </body>
 </html>