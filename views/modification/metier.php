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
    $titre = "Modification métier porteur";
     require 'views/layouts/head.php';
?>


<?php if($post): ?>

    <section class="modification">
        <div class="modification-container">

        <form method="post" class="modification-container-form">
            <div class="modification-container-form-bloc">
                <input type="hidden" class="form-control" id="pwd" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>"name="idetablissement"> 
                <input type="hidden" class="form-control" id="pwd" value="<?php echo htmlspecialchars($post['id_metierporteur']); ?>"name="id">
                <label for="" class="">Type de formation</label><br>
                    <div class="modification-container-form-bloc-flex">
                        
                        <select class="" name="typun">
                                
                                <option> <?php echo htmlspecialchars($post['typeformation1']); ?></option>       
                        
                                <option value="neant">Néant</option>                                <option value="AMB">AMB</option>
                                <option value="FPI">FPI</option>
                                <option value="FPQ">FPQ</option>
                                <option value="Masse">Masse</option>
                                
                        </select>
                     
                        <em>et</em>
                        
                        <select class="" name="typdeux">
                                
                                <option> <?php echo htmlspecialchars($post['typeformation2']); ?></option>       
                        
                                <option value="neant">Néant</option>                                <option value="AMB">AMB</option>
                                <option value="FPI">FPI</option>
                                <option value="FPQ">FPQ</option>
                                <option value="Masse">Masse</option>
                                
                        </select>
                        
                    </div>
                </div>

                <div class="modification-container-form-bloc">
                    <label for="pwd" class="">Nouveaux metiers à developper:</label><br>
                    <input type="text" class="" id="pwd" value="<?php echo htmlspecialchars($post['nouveaumetier']); ?>" name="newmetier">
                    
                </div>
                    
                
              
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="">Motif de la nouvelle implantation:</label><br>
                    <input type="text" class="" id="pwd" value="<?php echo htmlspecialchars($post['motif']); ?>" name="motif">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="pwd" class="">Prevision effectif par vague:</label><br>
                    <input type="text" class="" id="pwd" value="<?php echo htmlspecialchars($post['prevision']); ?>"name="prevision">
                </div>
                <div class="modification-container-form-bloc">
                    <label>Moyen disponible:</label>
                    <div class="">
                        <div class="">
                            <h5 for="pwd" class="">Infrastructure:</h5><br>
                            <select class="" name="infrastructure">
                            
                                <option><?php echo htmlspecialchars($post['infrastructure']); ?> </option>       
                         
                                
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        <div class="">
                            <h5 for="pwd" class="">Agrement de filière:</h5><br>
                            <select class="" name="agrement">
                            
                                <option> <?php echo htmlspecialchars($post['agrement']); ?></option>       
                         
                               
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        <div class="">
                            <h5 for="pwd" class="">Formateur:</h5><br>
                            <select class="" name="formateur">
                            
                                <option><?php echo htmlspecialchars($post['formateur']); ?> </option>       
                         
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        <div class="">
                            <h5 for="pwd" class="">Matériel:</h5><br>
                            <select class="" name="materiel">
                            
                                <option><?php echo htmlspecialchars($post['materiel']); ?> </option>       
                         
                              
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        
                 
                    </div>
                </div>
               
            <?php
            if ($mess) { 
                foreach ($mess as $message) { 
                    echo "<h3>$message</h3>";
                } 
            }
            ?>
                  <div class="modification-container-form-bouton">
                        <button type="submit" class="btn btn-primary" name="metiermodifier">Modifier</button>
                        <a href="?url=listmetierporteur&id=<?= $post['id_etablissement']?>" class="color:blue;">
                            <div>

                            Retour
                            </div>
                        </a>
                    </div>
            </form>
            </div>
       
   </section>

   <!-- hello -->
<?php endif; ?>