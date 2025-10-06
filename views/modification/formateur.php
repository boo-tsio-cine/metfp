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
            <!-- <h4 class="modif-info-container-detail"><?php echo html_entity_decode($post['id_formateur'],ENT_QUOTES,'UTF-8' ) . " et " . html_entity_decode($post['id_etablissement'], ENT_QUOTES,'UTF-8'); ?></h4> -->
            
            <form method="post" class="modification-container-form"">
            <div class="modification-container-form-bloc">
            <h1 class="modification-container-title">Modification formateur</h1>

                <input type="hidden" name="id" value="<?php  echo(htmlspecialchars($formateur['id_formateur'])) ?>">

                    <label for="pwd" class="form-label">Nom du formateur:</label>   <br>
                    <input type="text" class="" id="pwd" value="<?php  echo(htmlspecialchars($formateur['nom_formateur'])) ?>" name="nom">
                    
                </div>

                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Prénom du formateur:</label>    <br>
                    <input type="text" class="" id="pwd" value="<?php  echo(htmlspecialchars($formateur['prenom_formateur'])) ?>" name="prenom">
                    
                </div>


                
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Genre:</label><br>
                    <select name="genre" id="" class="genre">
                        <option value=""><?php  echo(htmlspecialchars($formateur['genre'])) ?></option>
                        <option value="male">Mâle</option>
                        <option value="femelle">Femelle</option>
                    </select>
                    
                </div>

                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Immatricule:</label><br>
                    <input type="text" class="" id="pwd" value="<?php  echo(htmlspecialchars($formateur['im'])) ?>" name="immatricule">
                    
                </div>
                    
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Diplôme:</label><br>
                    <input type="text" class="" id="pwd" value="<?php  echo(htmlspecialchars($formateur['diplome'])) ?>"  name="diplome">
                    
                </div>


                
              
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Matière enseigner:</label><br>
                    <input type="text" class="" id="pwd" name="matiere"  value="<?php  echo(htmlspecialchars($formateur['matiere'])) ?>" >
                </div>

                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Spécialité:</label><br>
                    <input type="text" class="" id="pwd" value="<?php  echo(htmlspecialchars($formateur['specialite'])) ?>"  name="specialite">
                    
                </div>

                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Contact:</label><br>
                    <div class="    ">
                        <div class="orange">
                  <h6>Orange</h6>

                            <input type="text" name="orange" id=""  value="<?php  echo(htmlspecialchars($formateur['orange'])) ?>" >
                        </div>
                        <div class="airtel">
                   
                        <h6>Airtel</h6>


                            <input type="text" name="airtel" id="" value="<?php  echo(htmlspecialchars($formateur['airtel'])) ?>" ">
                        </div>
                        <div class="telma">
                        <h6>Telma</h6>


                            <input type="text" name="telma" id=""  value="<?php  echo(htmlspecialchars($formateur['telma'])) ?>" >
                        </div>
                    </div>
                    
                </div>
                
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="form-label">Volume horaire hebdomadaire:</label><br>
                    <input type="number" class="" id="pwd"  value="<?php  echo(htmlspecialchars($formateur['volumehoraire'])) ?>"  name="volhor">
                    
                </div>
               
               
              
            <?php
            if ($mess) { 
                foreach ($mess as $message) { 
                    echo "<h3>$message</h3>";
                } 
            }
            ?>
                 <div class="modification-container-form-bouton">
          
                        <button type="submit" class="btn btn-primary" name="formateurmodifier">Modifier</button>
                        <a href="?url=listformateur&id=<?= $post['id_etablissement']?>" class="color:blue;">
                            <div>

                            Retour
                            </div>
                        </a>

                        </div>
                </div>
            </form>
            </div>
   


   </section>

   <?php endif; ?>