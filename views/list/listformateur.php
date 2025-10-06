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

        <a href="?url=formateur&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class="container list-detail-bloc-container">

        <h2  class="list-detail-bloc-container-title">Liste des formateurs</h2>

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
      
        <table class="list-formateur">
            <thead class=" list-entete list-formateur-entete">

                <tr class="list-formateur-entete-tr">
                     <th class=" ">Nom formateur

                    </th>
                     
                     <th class=" ">Immatricule

                    </th>
                     <th class=" ">Genre

                    </th>
                     <th class=" ">Diplôme

                    </th>
                     <th class=" ">Matière enseignés

                    </th>
                     <th class=" ">Spécialité

                    </th>
                     
                     <th class=" ">h/semaine

                    </th>
                    <th class=""></th>
                </tr>
            </thead>
                    <tbody class="list-table ">

                <?php if (!empty($formateurs)): ?>
                        <?php foreach ($formateurs as $formateur): ?>
                    <tr class="list-table">
                            <td class=""> 
                                <span class=""><?php echo html_entity_decode($formateur['nom_formateur'], ENT_QUOTES, 'UTF-8'); ?></span> <br>
                                <span class="table-listformateur-tr-td-prenom">

                                    <?php echo html_entity_decode($formateur['prenom_formateur'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>   
                                <ul>
                                <?php 
                                    $orange = html_entity_decode($formateur['orange'], ENT_QUOTES, 'UTF-8');
                                    if (!empty($orange) && $orange !== 'néant'): ?>
                                        <li><?php echo $orange; ?></li><br>
                                    <?php endif; ?>

                                    <?php 
                                    $airtel = html_entity_decode($formateur['airtel'], ENT_QUOTES, 'UTF-8');
                                    if (!empty($airtel) && $airtel !== 'néant'): ?>
                                        <li><?php echo $airtel; ?></li><br>
                                    <?php endif; ?>

                                    <?php 
                                    $telma = html_entity_decode($formateur['telma'], ENT_QUOTES, 'UTF-8');
                                    if (!empty($telma) && $telma !== 'néant'): ?>
                                        <li><?php echo $telma; ?></li>
                                    <?php endif; ?>

                                </ul>
                                </td>
                            <td class="table-listformateur-tr-td"><?php echo html_entity_decode($formateur['im'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="table-listformateur-tr-td"><?php echo html_entity_decode($formateur['genre'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="table-listformateur-tr-td"><?php echo html_entity_decode($formateur['diplome'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="table-listformateur-tr-td"><?php echo html_entity_decode($formateur['matiere'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="table-listformateur-tr-td"><?php echo html_entity_decode($formateur['specialite'], ENT_QUOTES, 'UTF-8'); ?></td>
                         
                            <td class="table-listformateur-tr-td"><?php echo html_entity_decode($formateur['volumehoraire'], ENT_QUOTES, 'UTF-8'); ?></td>
        
                            <td>
                            <a href="?url=modifierformateur&idformateur=<?= $formateur['id_formateur']?>" class="color:blue;"><i class="fas fa-edit"></i></a>
                            <form action="?url=supprimerFormateur&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce formateur ?');">
                                <input type="hidden" name="delete_idformateur" value="<?= $formateur['id_formateur'] ?>">
                                <button type="submit" name="delete_formateur">🗑️</button>
                             </form>


                            </td>
                    </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                <tr><td colspan="9">Aucun formateur trouvée.</td></tr>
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
