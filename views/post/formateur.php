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
            <h2  class="insert-element-title">Insertion du formateur</h2>
            <h4 class="insert-element-sous"><?php echo($post['type_etablissement']." ".$post['lieu_etablissement']) ?></h4>
            <form class="insert-element-form" method="POST">
                <input type="hidden" name="type" value="<?php echo($post['type_etablissement'])?>">
                <input type="hidden" name="id" value="<?php echo($post['id_etablissement'])?>">
                <input type="hidden" name="lieu" value="<?php echo($post['lieu_etablissement'])?>">
                <input type="hidden" name="region" value="<?php echo($post['id_region'])?>">
                
                <div class="insert-element-form-bloc">
                    <label for="pwd" class="">Nom du formateur:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter le nom du formateur...." name="nom">
                    
                </div>

                <div class="insert-element-form-bloc">
                    <label for="pwd" class="">Prénom du formateur:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter le prénom du formateur...." name="prenom">
                    
                </div>


                
                <div class="insert-element-form-bloc">
                    <label for="pwd" class="form-label">Genre:</label><br>
                    <select name="genre" id="" class="insert-element-form-bloc-select">
                        <option value=""></option>
                        <option value="male">Mâle</option>
                        <option value="femelle">Femelle</option>
                    </select>
                    
                </div>

                <div class="insert-element-form-bloc">
                    <label for="pwd">Immatricule:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter l'immatricule du formateur...." name="immatricule">
                    
                </div>
                    
                <div class="insert-element-form-bloc">
                    <label for="pwd">Diplôme:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter le diplôme du formateur...." name="diplome">
                    
                </div>


                
              
                <div class="insert-element-form-bloc">
                    <label for="pwd" class="">Matière enseigner:</label><br>
                    <input type="text" class="" id="pwd" name="matiere" placeholder="Entrer la matière enseigné du formateur....">
                </div>

                <div class="insert-element-form-bloc">
                    <label for="pwd">Spécialité:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter le spécialité du formateur...." name="specialite">
                    
                </div>

                <div class="insert-element-form-bloc">
                    <label for="pwd" class="form-label">Contact:</label><br>
                    <div class="insert-number-phone">
                        <div class="orange">
                   
                            <label for="">Orange</label><br>

                            <input type="text" name="orange" id="" value="" placeholder="orange...">
                        </div>
                        <div class="airtel">
                   
                            <label for="">Airtel</label><br>

                            <input type="text" name="airtel" id="" value="" placeholder="airtel...">
                        </div>
                        <div class="telma">
                    
                            <label for="">YAS</label><br>

                            <input type="text" name="telma" id="" value="" placeholder="telma...">
                        </div>
                    </div>
                    
                </div>
                
                <div class="insert-element-form-bloc">
                    <label for="pwd" >Volume horaire hebdomadaire:</label><br>
                    <input type="number" class="" id="pwd" placeholder="Enter le volume horaire du formateur...." name="volhor">
                    
                </div>
               
               
                
                <?php

                if($mess){ ?>
                <?php foreach($mess as $message) { ?>
                        <h3><?php echo $message ?></h3>
                        <?php } ?>
                <?php } 
                ?>
                <button type="submit" class="btn btn-primary" name="formateur">Envoyer</button>
            </form>
        </div>


    
    </div>


    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
 </body>
 </html>