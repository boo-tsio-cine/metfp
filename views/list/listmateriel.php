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

// Les variables GET (par exemple pour filtrer)
$type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : '';
$lieu = isset($_GET['lieu']) ? htmlspecialchars($_GET['lieu']) : '';
$region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : '';
$idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;

?>
<div class="list-detail-bloc">
    <div class="list-detail-bloc-btninsert">

        <a href="?url=materiel&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class="container list-detail-bloc-container">

<h2  class="list-detail-bloc-container-title">Liste des matériels</h2>

        <!-- Affichage des informations de l'établissement -->
        <?php if ($post): ?>
            <h4 class="list-detail-bloc-container-soustitle"><?php echo html_entity_decode($post['type_etablissement'],ENT_QUOTES,'UTF-8' ) . " " . html_entity_decode($post['lieu_etablissement'], ENT_QUOTES,'UTF-8'); ?></h4>
            <form action="listcapacite.php" method="get">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
            </form>
        <?php else: ?>
            <p>Aucun établissement trouvé pour cet ID.</p>
        <?php endif; ?>

        <!-- Affichage des capacités d'accueil -->
      
        <table class="list-materiel">
            <thead class="list-materiel-entete list-entete">

                <tr class="list-materiel-entete-tr">
                    <th class="list-materiel-entete-tr-th">Type</th>
                    <th class="list-materiel-entete-tr-th">Désignation</th>
                    <th class="list-materiel-entete-tr-th">Specification technique</th>
                    <th class="list-materiel-entete-tr-th">Unité</th>
                    <th class="list-materiel-entete-tr-th">Quantité</th>
                    <th class="list-materiel-entete-tr-th">Etat</th>
                    <th class="list-materiel-entete-tr-th">Observation</th>
                    <th class="list-materiel-entete-tr-th"></th>
                </tr>
                
            </thead>
            <tbody class="list-table">


                <?php if (!empty($materiel)): ?>
                        <?php foreach ($materiel as $materiels): ?>
                    <tr>
                            <td class="list-type"><?php echo html_entity_decode($materiels['type_materiel'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class=""><?php echo html_entity_decode($materiels['designation_materiel'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class=""><?php echo html_entity_decode($materiels['specification_technique_materiel'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class=""><?php echo html_entity_decode($materiels['unite_materiel'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class=""><?php echo html_entity_decode($materiels['quantite_materiel'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class=""><?php echo html_entity_decode($materiels['etat_materiel'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class=""><?php echo html_entity_decode($materiels['observations_materiel'], ENT_QUOTES, 'UTF-8'); ?></td>
          
                            <td>
                                <a href="?url=modifiermateriel&idmateriel=<?= $materiels['id_materiel']?>" class="color:blue;"><i class="fas fa-edit"></i></a>
                                <form action="?url=supprimerMateriel&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce materiel ?');">
    <input type="hidden" name="delete_idmateriel" value="<?= $materiels['id_materiel'] ?>">
    <button type="submit" name="delete_materiel">🗑️</button>
</form>


                            </td>
                    </tr>
                    <?php endforeach; ?>
                    </tr>
                    <?php else: ?>
            <tr><td colspan="9">Aucune  materiel trouvée.</td></tr>
        <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
