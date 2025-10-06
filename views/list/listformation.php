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

        <a href="?url=formation&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class="container list-detail-bloc-container">

<h2  class="list-detail-bloc-container-title">Liste des formations</h2>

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
        <table class="list-formation">
            <thead class="list-formation-entete list-entete">

                <tr class="list-formation-entete-tr">
                    <th class="list-formation-entete-tr-th ">
                     
                        Métiers

                    </th>
                    <th class="list-formation-entete-tr-th-type">
                                                Type

                    </th>
                    <th class="list-formation-entete-tr-th">
                                                Effectifs des apprenants

                    </th>
                    <th class="list-formation-entete-tr-th">
                                                Date

                    </th>
                    <th class="list-formation-entete-tr-th">
                                                Partenaire

                    </th>
                    <th class="list-formation-entete-tr-th">

                    </th>
                </tr>
                
            </thead>
            <tbody class="">


                <?php if (!empty($formation)): ?>
                    <?php foreach ($formation as $formations): ?>
                    <tr class="list-formation-table-tr list-table">
                            <td class="list-formation-table-tr-td list-formation-table-metier list-table"><?php echo html_entity_decode($formations['metier'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="list-formation-table-tr-td list-table"><?php echo html_entity_decode($formations['type_formation'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="list-formation-table-tr-td list-table">
                            <b><u>Effectif prévu :</u></b><br> <?php echo html_entity_decode($formations['prevision_effectif'], ENT_QUOTES, 'UTF-8'); ?> personnes.<br>
                            <?php  if($formations['realisation_homme'] !== "néant" && $formations['realisation_femme'] !== "néant" ){ ?>
                            <b><u>Réalisation : </u></b>
                                <ul>
                                    <ol><?= $formations['realisation_homme'] ?> hommes.</ol>
                                    <ol><?= $formations['realisation_femme'] ?> femmes.</ol>
                                </ul>    
                            <?php }    ?>
                                
                            </td>
                            <td class="list-formation-table-tr-td list-table">
                            <ul>
                                    <li><b><u>Debut :</u></b><br> <?= $formations['date_debut'] ?></li>
                                    <li><b><u> Fin :</u></b><br> <?= $formations['date_fin'] ?></li>
                                </ul> 
                            </td>
                            <td class="list-formation-table-tr-td list-formation-table-partenaire list-table"><?php echo html_entity_decode($formations['partenaire'], ENT_QUOTES, 'UTF-8'); ?></td>
        
                            <td class="list-formation-table-tr-td list-table">
                          
                            <a href="?url=modifierformation&idformation=<?= $formations['id_formation']?>" class="color:blue;"><i class="fas fa-edit"></i></a>
                            <!-- <?php if (isset($_SESSION['message'])): ?> -->
    <!-- <p style="color: green;"><?= $_SESSION['message']; unset($_SESSION['message']); ?></p>
<?php endif; ?>

                            <?php if (isset($_SESSION['error'])): ?>
                                <p style="color: red;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
                            <?php endif; ?> -->

                            <form action="?url=supprimerFormation&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette formation ?');">
                                <input type="hidden" name="delete_idformation" value="<?= $formations['id_formation'] ?>">
                                <button type="submit" name="delete_formation">🗑️</button>
                            </form>


                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
            <tr><td colspan="9">Aucune  formation trouvée.</td></tr>
        <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".list-formation-table-metier").forEach(td => {
        if (td.scrollHeight > td.clientHeight) {
            let btn = document.createElement("span");
            btn.innerText = "Voir plus";
            btn.classList.add("see-more");
            td.appendChild(btn);
            btn.style.display = "inline";

            btn.addEventListener("click", function () {
                td.style.height = "auto";
                btn.style.display = "none";
            });
        }
    });
});
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
