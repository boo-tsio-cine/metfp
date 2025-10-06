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

<?php require 'views/layouts/header_common.php'; ?>


<div class="list-detail-bloc">
    <div class="list-detail-bloc-btninsert">

        <a href="?url=activite&id=<?= $post['id_etablissement']?>" class="">Insérer</a>
       
    </div>
    <div class=" list-detail-bloc-container">

      <h2  class="list-detail-bloc-container-title">Liste des activités</h2>

        <!-- Affichage des informations de l'établissement -->
        <?php if ($post): ?>
            <h4 class="list-detail-bloc-container-soustitle"><?php echo html_entity_decode($post['type_etablissement'],ENT_QUOTES,'UTF-8' ) . " " . html_entity_decode($post['lieu_etablissement'], ENT_QUOTES,'UTF-8'); ?></h4>
            <form action="listcapacite.php" method="get">
                <input type="hidden" name="type" value="<?php echo html_entity_decode($post['type_etablissement']); ?>" readonly>
                <input type="hidden" name="id" value="<?php echo html_entity_decode($post['id_etablissement']); ?>" readonly>
                <input type="hidden" name="lieu" value="<?php echo html_entity_decode($post['lieu_etablissement']); ?>" readonly>
                <input type="hidden" name="region" value="<?php echo html_entity_decode($post['id_region']); ?>" readonly>
            </form>
        <?php else: ?>
            <p>Aucun établissement trouvé pour cet ID.</p>
        <?php endif; ?>
    

        <!-- Affichage des capacités d'accueil -->
      
        <table class="list-activite">
          <thead class="list-activite-entete list-entete">

              <tr class="">
                <th class="">Type</th>
                <th class=" ">Activité</th>
                <th class=" ">Produit</th>
                <th class="">Compte</th>
                <th class=""> PCOP</th>
                <th class=" ">Montant</th>
                <th class=" ">Actions effectuées</th>
               
                <th class=""></th>
              </tr>
          </thead>
          <tbody class="">

            <?php if (!empty($activite)): ?>
                  <?php foreach ($activite as $activites): ?>
                      <tr class="list-table">
                          <td class="list-type"><?php echo html_entity_decode($activites['type_activite'], ENT_QUOTES, 'UTF-8'); ?></td>
                          <td class="">
                            <b><u>
                            Activité : 
                            </b></u><br>
                            <?php echo html_entity_decode($activites['activite'], ENT_QUOTES, 'UTF-8'); ?>
                            <br>
                            <b><u>
                            Sous-activité : 
                            </b></u><br>
                            <?php echo html_entity_decode($activites['sous_activite'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                          
                          <td class=""><?php echo html_entity_decode($activites['produit'], ENT_QUOTES, 'UTF-8'); ?></td>
                          <td class=""><?php echo html_entity_decode($activites['compte'], ENT_QUOTES, 'UTF-8'); ?></td>
                          <td class=""><?php echo html_entity_decode($activites['libelle_pcop'], ENT_QUOTES, 'UTF-8'); ?></td>
                          <td class=""><?php echo html_entity_decode($activites['montant'], ENT_QUOTES, 'UTF-8'); ?></td>
                          <td class="">
                           <b><u>
                            Réalisé : 
                            </b></u><br>
                          <?php echo html_entity_decode($activites['realise'], ENT_QUOTES, 'UTF-8'); ?><br>
                           <b><u>
                            En cours : 
                            </b></u><br>
                          <?php echo html_entity_decode($activites['encours'], ENT_QUOTES, 'UTF-8'); ?>
                          </td>
                          
                          <td>
                              <a href="?url=modifieractivite&idactivite=<?= $activites['id_activite']?>" class="color:blue;"><i class="fas fa-edit"></i></a>
                            
                                
                                  <form action="?url=supprimerActivite&id=<?= $_GET['id']; ?>" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet activité ?');">
                                      <input type="hidden" name="delete_idactivite" value="<?= $activites['id_activite'] ?>">
                                      <button type="submit" name="delete_activite">🗑️</button>
                                  </form>

                          </td>
                      </tr>
                  <?php endforeach; ?>
            <?php else: ?>
                  <tr><td colspan="9">Aucune activité trouvée.</td></tr>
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
