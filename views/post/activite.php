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

    <div class="insert-complet">

     
        <div class="insert-complet">
            <h2 class="insert-element-title">Insertion des activités</h2>
            <h4 class="insert-element-sous"><?php echo($post['type_etablissement']." ".$post['lieu_etablissement']) ?></h4>
            <form class="insert-element-form" method="POST">
                <input type="hidden" name="type" value="<?php echo($post['type_etablissement'])?>">
                <input type="hidden" name="id" value="<?php echo($post['id_etablissement'])?>">
                <input type="hidden" name="lieu" value="<?php echo($post['lieu_etablissement'])?>">
                <input type="hidden" name="region" value="<?php echo($post['id_region'])?>">

                    <div class="insert-element-form-bloc">
                        <label for="nom">Type d'activité</label><br>
                        <select name="typeactivite" id="" class="insert-element-form-bloc-select-type">
                                    <option value=""></option>
                                    <option value="rpi">RPI</option>
                                    <option value="fce">FCE</option>
                                    <option value="ptf">PTF</option>
                                    
                                </select>
                    </div>
                    
                    <div class="insert-element-form-bloc">
                        <label for="nom">Activité</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez le sous-activité" name="activite">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Sous-activité</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez le sous-activité" name="sousact">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="email">Produit</label><br>
                        <input type="text" class="" id="text" placeholder="Entrer le produit" name="produit">
                    </div>
                
                    <div class="insert-element-form-bloc">
                        <label for="email">Compte</label><br>
                        <input type="text" name="compte" id="" class="" id="text" placeholder="Entrer le numéro compte">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="email">Libellé PCOP</label><br>
                        <input type="text" name="pcop" id="" class="" id="text" placeholder="Entrer le libellé">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Le montant</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez le montant" name="montant">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Réalisé</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez la réalisation" name="realise">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Activité/sous activité en cours</label><br>
                        <!-- <input type="text" class="" id="nom" placeholder= name=""> -->
                        <textarea name="actencours" placeholder="Entrez l'activité ou sous-activité"></textarea>
                    </div>
                    
                <?php

                if($mess){ ?>
                <?php foreach($mess as $message) { ?>
                        <h3><?php echo $message ?></h3>
                        <?php } ?>
                <?php } 
                ?>
                <button type="submit" class="insert-element-form-bloc-button" name="materiel">Envoyer</button>
            </form>
            </div>
        </div>


    
    </div>


    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
 </body>
 </html>