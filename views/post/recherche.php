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
$titre = "Recherche ";
require_once 'views/layouts/header.php';


 ?>
 <div class="container">
 

<form action="" method="POST" class="recherche-form">
    <input type="text" name="keyword" placeholder="Entrez un mot-clé" class="recherche-form-input" required>
    <button type="submit" name="search">Rechercher</button>
</form>

<h2>Résultats :</h2>
<ul>
    <?php if (!empty($results)): ?>
        <?php
            // Récupération du mot-clé
            $keyword = htmlspecialchars($_POST['keyword']);

            // Fonction pour surligner le mot-clé sans modifier sa casse d'origine
            function highlightKeyword($text, $keyword) {
                return preg_replace("/\b" . preg_quote($keyword, '/') . "\b/i", "<strong><u>$0</u></strong>", $text);
            }
        ?>

        <?php foreach ($results as $result): ?>
            <?php
            // Vérifie si les colonnes existent dans le résultat
            $description = !empty($result['description']) ? $result['description'] : '';
            $type = !empty($result['type']) ? $result['type'] : '';
            $detail = !empty($result['detail']) ? $result['detail'] : '';
            $source = ucfirst($result['source']); // Nom de la table d'origine

            // Mise en évidence du mot-clé dans les colonnes
            $highlightedDescription = highlightKeyword($description, $keyword);
            $highlightedType = highlightKeyword($type, $keyword);
            $highlightedDetail = highlightKeyword($detail, $keyword);
            ?>

            <li>
                <?php if (!empty($highlightedDescription)): ?>
                    <p><strong>Description :</strong> <?= $highlightedDescription ?></p>
                <?php endif; ?>

                <?php if (!empty($highlightedType)): ?>
                    <p><strong>Type :</strong> <?= $highlightedType ?></p>
                <?php endif; ?>

                <?php if (!empty($highlightedDetail)): ?>
                    <p><strong>Autre Détail :</strong> <?= $highlightedDetail ?></p>
                <?php endif; ?>

                <em>  
                    <p> 
                        <?php 
                        $links = [
                            "Capacitedaccueil" => "Capacité d'accueil",
                            "Activite" => "Activité",
                            "Materiels" => "Matériels",
                            "Metierporteur" => "Métier porteur",
                            "Region" => "Région",
                            "Etablissement" => "Etablissement",
                            "Formateur" => "Formateur",
                            "Formation" => "Formation",
                            "Obstacles" => "Obstacles",
                            "Partenaire" => "Partenaire"
                        ];
                        
                        if (isset($links[$source])) {
                            $url = ($source == "Region") ? "regiondetail" : "detailrecherche";
                            ?>
                            <p><?= $links[$source] ?> | <a href="?url=<?= $url ?>&id=<?= $result['id'] ?>&source=<?= $result['source'] ?>" style="color:blue;">Voir les détails</a></p>
                        <?php } else { ?>
                            <p><strong>Source :</strong> <?= $source ?></p>
                        <?php } ?>
                    </p> 
                </em>
                _________________________________________________________
            </li>
        <?php endforeach; ?>

    <?php else: ?>
        <li>Aucun résultat trouvé.</li>
    <?php endif; ?>
</ul>

</div>



<?php require_once 'public/js/recherche.js' ?>


<script src="public/fontawesome/js/all.css"></script>
    <script src="public/fontawesome/js/all.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.css"></script>
    <script src="public/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="public/js/deconnect.js"></script>