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
   $titre = "Détail par région";
   require_once 'views/layouts/header.php';
   // Les variables GET (par exemple pour filtrer)
$type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : '';
$lieu = isset($_GET['lieu']) ? htmlspecialchars($_GET['lieu']) : '';
$region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : '';
$idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;

   

?>


<h2 class="detail-region-title">Liste des établissements de la région : <?= htmlspecialchars($nom_region) ?></h2>

<table class="detail-region">
    <thead class="detail-region-part">
        <tr>
           
            <th>Type</th>
            <th>Lieu</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($etablissements as $etablissement) : ?>
            <tr>
             
                <td><?= htmlspecialchars($etablissement['type_etablissement']) ?></td>
                <td>
                <!-- <?= htmlspecialchars($etablissement['lieu_etablissement']) ?><?= htmlspecialchars($etablissement['id_etablissement']) ?> -->
                <a href="?url=detail&id=<?= $etablissement['id_etablissement']?>" class="list-etablissement-table-tbody-td-lieu" style="">
                    <?= $etablissement['lieu_etablissement'] ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>





<script src="public/fontawesome/js/all.css"></script>
    <script src="public/fontawesome/js/all.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.css"></script>
    <script src="public/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="public/js/deconnect.js"></script>