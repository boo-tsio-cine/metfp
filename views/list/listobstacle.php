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

        <a href="?url=obstacle&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class="container list-detail-bloc-container">

        <h2  class="list-detail-bloc-container-title">Liste des obstacles</h2>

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
      
        <table class="list-detail-bloc-container-table">
            <thead class="list-detail-bloc-container-table-thead">

                <tr class="list-detail-bloc-container-table-thead-tr ">
                    <th class="list-detail-bloc-container-table-thead-tr-th list-obstacle-width">
                        Problèmes rencontrés
                        
                    </th>
                    <th class="list-detail-bloc-container-table-thead-tr-th list-obstacle-width">
                        Les solutions
                        
                    </th>
                    <th class="table-listobstacle-tr-th-user"></th>
                </tr>
            </thead> 
            <tbody class="list-detail-bloc-container-table-tbody">

        <?php if (!empty($obstacle)): ?>
            <?php foreach ($obstacle as $obstacles): ?>
            <tr class="list-table">
                    <td class="table-listobstacle-tr-td list-obstacle-width">
                 
                    <?php echo html_entity_decode($obstacles['probleme'], ENT_QUOTES, 'UTF-8'); ?>
               
                    </td>
                    <td class="table-listobstacle-tr-td list-obstacle-width"><?php echo html_entity_decode($obstacles['solution'], ENT_QUOTES, 'UTF-8'); ?></td>
 <!-- <li>Capacité :  places, Type : <?php echo htmlspecialchars($capacite['etat']); ?></li> -->
                <td>
                    <a href="?url=modifierobstacle&idobstacles=<?php echo htmlspecialchars($obstacles['id_obstacle']); ?>" class="color:blue;"><i class="fas fa-edit"></i></a>
                    <form action="?url=supprimerObstacle&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet obstacle ?');">
    <input type="hidden" name="delete_idobstacle" value="<?= $obstacles['id_obstacle'] ?>">
    <button type="submit" name="delete_obstacle">🗑️</button>
</form>


                </td>
            </tr>
            <?php endforeach; ?>
                    <?php else: ?>
            <tr><td colspan="9">Aucune  obstacle trouvée.</td></tr>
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
