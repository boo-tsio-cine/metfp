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

        <a href="?url=capacite&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class="container ">

        <h2 class="list-detail-bloc-container-title">Liste des capacités d'accueil</h2>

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
        
        <div class="">
      
            <table class="list-capacite">
                <thead class="list-capacite-entete list-entete">

                    <tr class="list-capacite-entete-tr">
                        <th class="list-capacite-entete-tr-th">Nom salle</th>
                        <th class="list-capacite-entete-tr-th">Utilisation</th>
                        <th class="list-capacite-entete-tr-th">Dimension(m)</th>
                        <th class="list-capacite-entete-tr-th">Effectif</th>
                        <th class="list-capacite-entete-tr-th">Etat</th>
                        <th class="list-capacite-entete-tr-th"></th>
                    </tr>        
                            
                        
                </thead>
            
               
                <tbody class="list-capacite-table">

                    <?php if (!empty($capacites)): ?>
                        <?php foreach ($capacites as $capacite): ?>
                            <tr class="list-table">
                                <td class="table-capacite-tr-td ">
                                    <?php echo html_entity_decode($capacite['nom_salle'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td class="table-capacite-tr-td list-table">
                                    <?php echo html_entity_decode($capacite['utilisation_salle'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td class="table-capacite-tr-td list-table">
                                    <ul>
                                        <li><b><u>
                                            Longueur</u></b> :  <?php echo html_entity_decode($capacite['longueur_salle'], ENT_QUOTES, 'UTF-8'); ?>
                                        </li>
                                        <li><b><u>
                                            Largeur</u></b> : <?php echo html_entity_decode($capacite['largeur_salle'], ENT_QUOTES, 'UTF-8'); ?> 
                                        </li>
                                        <li><b><u>
                                            Hauteur</u></b> : <?php echo html_entity_decode($capacite['hauteur_salle'], ENT_QUOTES, 'UTF-8'); ?>
                                        </li>
                                    </ul>
                                   
                                </td>
                               
                                <td class="table-capacite-tr-td list-table">
                                    <?php echo html_entity_decode($capacite['effectif_salle'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td class="table-capacite-tr-td list-table">
                                    <?php echo html_entity_decode($capacite['etat'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td class="list-table">
                                    <a href="?url=modifiercapacite&idc=<?= $capacite['id_capacite']?>" class="color:blue;"><i class="fas fa-edit"></i></a>
                                
                                    <form action="?url=supprimerCapacite&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce capacité d accueil ?');">
                                        <input type="hidden" name="delete_idcapacite" value="<?= $capacite['id_capacite'] ?>">
                                        <button type="submit" name="delete_capacite">🗑️</button>
                                    </form>

                                </td>
                            </tr>
                                                <?php endforeach; ?>
                                                <?php else: ?>
                    <tr><td colspan="9">Aucune capacité d'accueil trouvée.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</section>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
