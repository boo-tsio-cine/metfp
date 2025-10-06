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
    $titre = "Modification des activités";
    
?>
<?php require 'views/layouts/head.php'; ?>


<?php if ($post): ?>

    <section class="modification">
        <div class="modification-container">
                <!-- <h4><?php echo htmlspecialchars($post['id_activite']); ?></h4> -->
                <h1 class="modification-container-title">Modification activité</h1>
            <form action="" class="modification-container-form" method="post">
                <input type="hidden" name="id" id="" value="<?php echo htmlspecialchars($post['id_activite']); ?>">
                <?php if ($post): ?>
        
                <div class="modification-container-form-bloc">
            
    

                    <label for="nom">Type d'activité</label><br>

                    <select name="type" id="" class="modification-container-form-bloc-select">
                        <option value="<?php echo htmlspecialchars(trim($post['type_activite']));?> "><?php echo htmlspecialchars($post['type_activite']); ?>  </option>
                            <option value="rpi">RPI</option>
                            <option value="fce">FCE</option>
                            <option value="ptf">PTF</option>
                                                                
                        </select>
                </div>
                <div class="modification-container-form-bloc">
                    <label for="nom">Activité</label> <br>

                    <input type="text" name="test" id="" value="<?php echo html_entity_decode(trim($post['activite'])); ?>">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="nom">Sous-activité</label> <br>

                    <input type="text" name="sous" id="" value="<?php echo html_entity_decode(trim($post['sous_activite'])); ?>">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="email">Produit</label> <br>

                    <input type="text" name="prod" id="" value="<?php echo html_entity_decode(trim($post['produit'])); ?>">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="email">Compte</label> <br>
                                
                    <input type="text" name="compte" id="" value="<?php echo html_entity_decode(trim($post['compte'])); ?>">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="email">Libellé PCOP</label> <br>

                    <input type="text" name="libelle" id="" value="<?php echo html_entity_decode(trim($post['libelle_pcop'])); ?>">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="nom">Le montant</label> <br>

                    <input type="text" name="montant" id="" value="<?php echo html_entity_decode(trim($post['montant'])); ?>">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="nom">Réalisé</label> <br>

                    <input type="text" name="realise" id="" value="<?php echo html_entity_decode(trim($post['realise'])); ?>">
                </div>
                <div class="modification-container-form-bloc">
                    <label for="nom">Activité/sous activité en cours</label> <br>

                    <!-- <input type="text" name="encours" id="" valu=""> -->
                    <textarea name="encours" ><?php echo html_entity_decode(trim($post['encours'])); ?></textarea>
                </div>
                                            
                <?php if (!empty($mess)) {
                    foreach ($mess as $message) {
                        echo "<h3>$message</h3>";
                    }
                } ?>
                <div class="modification-container-form-bouton">

                    <button type="submit" name="modifier">Modifier</button>
                    <a href="?url=listactivite&id=<?= $post['id_etablissement']?>" class="color:blue;">
                        <div>

                            Retour
                        </div>
                            </a>
                </div>
            </form>
            <?php else: ?>
            <p>Aucune activité trouvée.</p>
        <?php endif; ?>
        </div>
    


    </section>
<?php endif; ?>
