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

        <a href="?url=metierporteur&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class="container">

        <h2 class="list-detail-bloc-container-title">
            Liste des métiers porteurs

        </h2>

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
      
        <table class="list-metier">
            <thead class="list-metier-entete ">
                <tr class="list-metier-entete-tr list-entete">
                    <th class="list-metier-entete-tr-th list-metier-type">Type</th>
                    <th class="list-metier-entete-tr-th">Nouveaux métier à développer</th>
                    <th class="list-metier-entete-tr-th">Prévision</th>
                    <th class="list-metier-entete-tr-th">Moyen disponible</th>
                    <th class="list-metier-entete-tr-th"></th>
                </tr>
            </thead>
            <tbody class="list-metier-table">
                <?php if (!empty($metier)): ?>
                    <?php foreach ($metier as $metiers): ?>
                        <tr class="list-metier-table-tr list-table">
                            <td class="list-metier-table">
                                <?php 
                                    echo html_entity_decode($metiers['typeformation1'], ENT_QUOTES, 'UTF-8'); 
                                    if (!empty($metiers['typeformation2']) && $metiers['typeformation2'] !== "néant") {
                                        echo " & " . html_entity_decode($metiers['typeformation2'], ENT_QUOTES, 'UTF-8');
                                    }
                                ?>
                            </td>

                            <td class="list-metier-table">
                                <b><u>Nouveau métier</u></b> :<br> <?php echo html_entity_decode($metiers['nouveaumetier'], ENT_QUOTES, 'UTF-8'); ?><br>
                                <b><u>Motif</u></b> :<br> <?php echo html_entity_decode($metiers['motif'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            
                            <td class="list-metier-table"><?php echo html_entity_decode($metiers['prevision'], ENT_QUOTES, 'UTF-8'); ?></td>

                            <td class="list-metier-table">
                                <b><u>Infrastructure</u></b> :<br> <?php echo html_entity_decode($metiers['infrastructure'], ENT_QUOTES, 'UTF-8'); ?><br>
                                <b><u>Agrement de philière</u></b> :<br> <?php echo html_entity_decode($metiers['agrement'], ENT_QUOTES, 'UTF-8'); ?><br>
                                <b><u>Formateur</u></b> :<br> <?php echo html_entity_decode($metiers['formateur'], ENT_QUOTES, 'UTF-8'); ?><br>
                                <b><u>Matériel</u></b> :<br> <?php echo html_entity_decode($metiers['materiel'], ENT_QUOTES, 'UTF-8'); ?><br>
                            </td>

                            <td class="">
                                <a href="?url=modifiermetier&idmetier=<?php echo htmlspecialchars($metiers['id_metierporteur']); ?>">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="?url=supprimerMetier&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce métier ?');">
                                    <input type="hidden" name="delete_idmetierporteur" value="<?= $metiers['id_metierporteur'] ?>">
                                    <button type="submit" name="delete_metierporteur">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr class=""><td class="" colspan="5">Aucun métier porteur trouvé.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

            
        </table>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
