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
            <h2 class="insert-element-title">Insertion du métier porteur</h2>
            <h4 class="insert-element-sous"><?php echo($post['type_etablissement']." ".$post['lieu_etablissement']) ?></h4>
            <form class="insert-element-form" method="POST">
                <input type="hidden" name="type" value="<?php echo($post['type_etablissement'])?>">
                <input type="hidden" name="id" value="<?php echo($post['id_etablissement'])?>">
                <input type="hidden" name="lieu" value="<?php echo($post['lieu_etablissement'])?>">
                <input type="hidden" name="region" value="<?php echo($post['id_region'])?>">
                
                <div class="insert-element-form-bloc">
                    <label for="" class="form-label">Type de formation</label><br>
                    <div class="insert-element-form-bloc-select-twotype">
                    
                        <select class="" name="formation1">
                                
                                <option> </option>       
                        
                                <option value="AMB">AMB</option>
                                <option value="FPI">FPI</option>
                                <option value="FPQ">FPQ</option>
                                <option value="Masse">Masse</option>
                                
                        </select>
                        <em>et</em>
                        <select class="" name="formation2">
                                
                                <option> </option>       
                        
                                <option value="AMB">AMB</option>
                                <option value="FPI">FPI</option>
                                <option value="FPQ">FPQ</option>
                                <option value="Masse">Masse</option>
                                
                        </select>
                    </div>
                </div>


                <div class="insert-element-form-bloc">
                    <label for="pwd" class="">Nouveaux metiers à developper:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter le nouveau métier" name="nouveaumetier">
                    
                </div>
                    
                
              
                <div class="insert-element-form-bloc">
                    <label for="pwd" class="">Motif de la nouvelle implantation:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter motif" name="motif">
                </div>
                <div class="insert-element-form-bloc">
                    <label for="pwd" class="">Prevision effectif par vague:</label><br>
                    <input type="text" class="" id="pwd" placeholder="Enter votre prévision" name="prevision">
                </div>
                <div class="">
                    <label for="pwd" class="">Moyen disponible:</label><br>
                    <div class="">
                        <div class="insert-element-form-bloc">
                            <label for="pwd" class="">Infrastructure:</label><br>
                            <select class=" insert-element-form-bloc-select-type"name="infrastructure">
                            
                                <option> </option>       
                         
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        <div class="insert-element-form-bloc">
                            <label for="pwd" class="">Agrement de filière:</label><br>
                            <select class="insert-element-form-bloc-select-type" name="agrement">
                            
                                <option> </option>       
                         
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        <div class="insert-element-form-bloc">
                            <label for="pwd" class="">Formateur:</label><br>
                             <select class="insert-element-form-bloc-select-type" name="formateur"><br>
                            
                                <option> </option>       
                         
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        <div class="insert-element-form-bloc">
                            <label for="pwd" class="">Matériel:</label><br>
                             <select class="insert-element-form-bloc-select-type "name="materiel">
                            
                                <option> </option>       
                         
                                <option value="Oui">Oui</option>
                                <option value="Non">Non</option>
                                <option value="En cours">En cours</option>
                                
                            </select>
                        </div>
                        
                 
                    </div>
                </div>
               
                
                <?php

                if($mess){ ?>
                <?php foreach($mess as $message) { ?>
                        <h3><?php echo $message ?></h3>
                        <?php } ?>
                <?php } 
                ?>
                <button type="submit" class="insert-element-form-bloc-button" name="addmetier">Insérez</button>
            </form>
        </div>


    
    </div>


    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
 </body>
 </html>