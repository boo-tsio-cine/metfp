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
        <h2 class="insert-element-title">Insertion du capacité d'accueil</h2>
        <h4 class="insert-element-sous"><?php echo($post['type_etablissement']." ".$post['lieu_etablissement']) ?></h4>
        <form class="insert-element-form" method="POST">
           

                <input type="hidden" name="type" value="<?php echo($post['type_etablissement'])?>">
                <input type="hidden" name="id" value="<?php echo($post['id_etablissement'])?>">
                <input type="hidden" name="lieu" value="<?php echo($post['lieu_etablissement'])?>">
                <input type="hidden" name="region" value="<?php echo($post['id_region'])?>">

            <div class="insert-element-form-bloc">
                <label for="nom">Nom du salle</label><br>
                <input type="text" class="" id="nom" placeholder="Entrez nom du salle" name="nomsalle">
            </div>
            <div class="insert-element-form-bloc">
                <label for="email">Utilisation du salle</label><br>
                <input type="text" class="" id="text" placeholder="Utilisation salle" name="utilisation">
            </div>

            <div class="insert-element-form-bloc">
                <label for="email">Dimension de la salle</label><br>
                <div class="insert-element-form-bloc-dimension">
                    <div>
                        <h6>Longueur</h6>    
                        <input type="text" class="insert-element-form-bloc-dimension-number" id="longueur" 
                        placeholder="Entrez la longueur" name="longueur"
                        pattern="^\d+([,.]\d+)?$" title="Entrez un nombre avec une virgule ou un point (ex: 12,5 ou 12.5)"
                        oninput="this.value = this.value.replace(/,/g, '.')">

                    </div>
                    <div>
                        <h6>Largeur</h6>    
                        <input type="text" class="insert-element-form-bloc-dimension-number" id="email" placeholder="Entrez la largeur" name="largeur"  pattern="^\d+([,.]\d+)?$" title="Entrez un nombre avec une virgule ou un point (ex: 12,5 ou 12.5)">
                    </div>
                    <div>
                        <h6>Hauteur</h6>    
                        <input type="text" class="insert-element-form-bloc-dimension-number" id="email" placeholder="Entrez la hauteur" name="hauteur"                         oninput="this.value = this.value.replace(/,/g, '.')">
                        <!-- pattern="^\d+([,.]\d+)?$" → Accepte les nombres avec une virgule ou un point. -->
                        <!-- oninput="this.value = this.value.replace(/,/g, '.')" → Convertit automatiquement , en . pour éviter les erreurs en base de données. -->
                        <!-- title="..." → Affiche une aide à l'utilisateur si le format est incorrect. -->
                    </div>
                </div>
            </div>
            <div class="insert-element-form-bloc">
                <label for="email">Effectif des apprenants</label><br>
                <input type="number" class="" id="email" placeholder="Entrez effectif" name="effectif">
            </div>
            <div class="insert-element-form-bloc">
                <label for="email">Etat</label><br>
                <input type="text" class="" id="email" placeholder="Entrez l'état" name="etats">
            </div>

            <?php
            if ($mess) { 
                foreach ($mess as $message) { 
                    echo "<h3>$message</h3>";
                } 
            }
            ?>

            <button type="submit" class="insert-element-form-bloc-button"  name="createcapacite">
            
            Insérez
            </button>
        </form>
    </div>
</div>


       
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
 </body>
 </html>