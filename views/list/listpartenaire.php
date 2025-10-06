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
   <a href="?url=partenaire&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class=" container">

        <h2  class="list-detail-bloc-container-title">Liste des partenaires</h2>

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
      
        <table class="list-partenaire">
            <thead class="list-partenaire-entete ">
                <tr class="list-partenaire-entete-tr list-entete">
                    <th class="list-partenaire-entete-tr-th">Détail du partenariat</th>
                   
                   
                    <th class="list-partenaire-entete-tr-th">Bilan</th>
                    
                    
                    <th class="list-partenaire-entete-tr-th"></th>
                </tr>
            </thead>
            <tbody class="">
                <?php if (!empty($partenaire)): ?>
                    <?php foreach ($partenaire as $partenaires): ?>
                        <tr class="list-table">
                            <td class="">
                                <ul>
                                    <li>
                                        <b><u>Nom du partenariat :</u></b><br>
                                        <?php echo html_entity_decode($partenaires['nom_partenaire'], ENT_QUOTES, 'UTF-8'); ?>
                                    </li>
                                    <li>
                                        <b><u>Intitulé :</u></b><br>
                                        <?php echo html_entity_decode($partenaires['intitule_partenaire'], ENT_QUOTES, 'UTF-8'); ?>
                                    </li>
                                    <li>
                                        <b><u>Objectif :</u></b><br>
                                        <?php echo html_entity_decode($partenaires['objectif_partenaire'], ENT_QUOTES, 'UTF-8'); ?>
                                    </li>
                                    <li>
                                        <b><u>Durée :</u></b><br>
                                        <?php echo html_entity_decode($partenaires['duree_partenaire'], ENT_QUOTES, 'UTF-8'); ?>
                                    </li>
                                    <li>
                                        <b><u>Début :</u></b><br>
                                        <?php echo html_entity_decode($partenaires['debut_partenaire'], ENT_QUOTES, 'UTF-8'); ?>
                                    </li>
                                    <li>
                                        <b><u>Fin :</u></b><br>
                                        <?php echo html_entity_decode($partenaires['fin_partenaire'], ENT_QUOTES, 'UTF-8'); ?>
                                    </li>


                                </ul>
                               
                                
                       
                            </td>
                            
                            
                           
                                
                                <td class="">
                                    <ul>
                                        <li>
                                            <b><u>Appréciation :</u></b><br>
                                            <?php echo html_entity_decode($partenaires['app'], ENT_QUOTES, 'UTF-8'); ?>
                                        </li>
                                        <li>
                                            <b><u>Réalisation :</u></b><br>
                                            <?php echo html_entity_decode($partenaires['realisation'], ENT_QUOTES, 'UTF-8'); ?>
                                        </li>
                                        <li>
                                            <b><u>En cours :</u></b><br>
                                            <?php echo html_entity_decode($partenaires['actencours'], ENT_QUOTES, 'UTF-8'); ?>
                                        </li>
                                        <li>
                                            <b><u>Prévision :</u></b><br>
                                            <?php echo html_entity_decode($partenaires['prevision'], ENT_QUOTES, 'UTF-8'); ?>
                                        </li>


                                </ul>
                               
                                
                            </td>
                            
                            <td class="">
                                <a href="?url=modifierpartenaire&idpartenaire=<?php echo htmlspecialchars($partenaires['id_partenaire']); ?>">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="?url=supprimerPartenaire&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce partenariat?');">
                                    <input type="hidden" name="delete_idpartenaire" value="<?= $partenaires['id_partenaire'] ?>">
                                    <button type="submit" name="delete_partenaire">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr class=""><td class="" colspan="9">Aucun partenaire trouvé.</td></tr>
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
