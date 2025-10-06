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

<div class=" insert-complet">

     
        <div class="insert-complet">
            <h2 class="insert-element-title">Insertion de partenaire</h2>
            <h4 class="insert-element-sous"><?php echo($post['type_etablissement']." ".$post['lieu_etablissement']) ?></h4>
            <form class="insert-element-form" method="POST">
                <input type="hidden" name="type" value="<?php echo($post['type_etablissement'])?>">
                <input type="hidden" name="id" value="<?php echo($post['id_etablissement'])?>">
                <input type="hidden" name="lieu" value="<?php echo($post['lieu_etablissement'])?>">
                <input type="hidden" name="region" value="<?php echo($post['id_region'])?>">
                <div class="insert-element-form-bloc">
                        <label for="nom">Nom partenaire</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez le nom du partenaire...." name="nom">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Intitulé du projet</label><br>
                        <input type="text" class="" id="nom" placeholder="Entrez l'intitulé du projet...." name="intitule">
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="email">Objectif du partenariat</label><br>
                        <input type="text" class="" id="text" placeholder="Entrer l'objectif du partenariat...." name="objectif">
                    </div>
                
                    <div class="insert-element-form-bloc">
                        <label for="email">Durée du partenariat</label><br>
                        <div class="insert-element-form-bloc-flex">
                        
                                <input type="number" name="duree" id="">
                
                         
                                <select name="date" id="">
                                    <option value=""></option>
                                    <option value="jours">Jours</option>
                                    <option value="semaines">Semaines</option>
                                    <option value="mois">Mois</option>
                                    <option value="annee">Ans</option>
                                </select>
                 
                        </div>
                         
                        
                        
                            
                    </div>
                    <div class="insert-element-form-bloc">
                        <div class="insert-date-flex">
                            <div class="">
                                <label for="email">Début du partenariat</label><br>
                                <div class="insert-element-form-bloc-flex-date ">
                                    <input type="text" name="debutjours" id="">
                                   <select name="debutmois" id="">
                                    <option value=""></option>
                                    <option value="01">Janvier</option>
                                    <option value="02">Février</option>
                                    <option value="03">Mars</option>
                                    <option value="04">Avril</option>
                                    <option value="05">Mai</option>
                                    <option value="06">Juin</option>
                                    <option value="07">Juillet</option>
                                    <option value="08">Août</option>
                                    <option value="09">Septembre</option>
                                    <option value="10">Octobre</option>
                                    <option value="11">Novembre</option>
                                    <option value="12">Décembre</option>
                                   </select>
                                    <input type="text" name="debutannee" id="">
                                </div>
                        
                            </div>
                            <div class="">
                                <label for="email">Fin du partenariat</label><br>
                                <div class="insert-element-form-bloc-flex-date ">
                                    <input type="text" name="finjours" id=""class="insert-element-form-bloc-flex-date-debut ">
                                    <select name="finmois" id="">
                                    <option value=""></option>
                                    <option value="01">Janvier</option>
                                    <option value="02">Février</option>
                                    <option value="03">Mars</option>
                                    <option value="04">Avril</option>
                                    <option value="05">Mai</option>
                                    <option value="06">Juin</option>
                                    <option value="07">Juillet</option>
                                    <option value="08">Août</option>
                                    <option value="09">Septembre</option>
                                    <option value="10">Octobre</option>
                                    <option value="11">Novembre</option>
                                    <option value="12">Décembre</option>
                                   </select>
                                    <input type="text" name="finannee" id="" class="insert-element-form-bloc-flex-date insert-fin">
                                </div>
                            </div>
                         </div>
                    </div>

                    <div class="insert-element-form-bloc">
                        <label for="nom">Appréciation</label><br>
                        <!-- <input type="text" name="app" id="" > -->
                        <textarea name="app" id="" placeholder="Entrer l'appréciation...."></textarea>
                    </div>
                           
                    <div class="insert-element-form-bloc">
                        <label for="nom">Réalisation</label><br>
                        <!-- <input type="text" class="" id="nom" name=""> -->
                        <textarea name="realisation" id=""  placeholder="Entrez la réalisation...."></textarea>
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Activité en cours</label><br>
                        <!-- <input type="text" class="" id="nom"  name=""> -->
                        <textarea name="activite" id="" placeholder="Entrez l'activité en cours...."></textarea>
                    </div>
                    <div class="insert-element-form-bloc">
                        <label for="nom">Prévision</label><br>
                        <!-- <input type="text" class="" id="nom" name=""> -->
                        <textarea name="prevision" id=""  placeholder="Entrez la prévision...."></textarea>
                    </div>
                    <h4>
                        <?php
                        if($mess){ ?>
                        <?php foreach($mess as $message) { ?>
                                <h3><?php echo $message ?></h3>
                                <?php } ?>
                        <?php } 
                        ?>
                    </h4>
                <button type="submit" class="btn btn-primary" name="partenaire">Envoyer</button>
            </form>
        </div>


    
    </div>


    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
 </body>
 </html>