<?php
    session_start();
    // Empêcher la mise en cache de cette page
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['immatricule'])) {
        header('Location: index.php?url=connexion');
        exit();
    }

    $titre = "Modification de l'établissement";
    require 'views/layouts/head.php';
?>

<?php if ($post): ?>
    <section class="modification">
        <div class="modification-container">
            <h1 class="modification-container-title">Modifier établissement</h1>

            <!-- Formulaire de modification -->
            <form action="" class="modification-container-form" method="post">
                <div class="modification-container-form-bloc">
                    <label for="nom">Type de l'établissement</label><br>
                    <input type="text" class="" id="nom" 
                           value="<?= htmlspecialchars($post['type_etablissement'], ENT_QUOTES, 'UTF-8'); ?>" 
                           name="type">
                </div>

                <div class="modification-container-form-bloc">
                    <label for="lieu">Lieu de l'établissement</label><br>
                    <input type="text" class="" id="lieu" 
                           value="<?= htmlspecialchars($post['lieu_etablissement'], ENT_QUOTES, 'UTF-8'); ?>" 
                           name="lieu">
                </div>

                <input type="hidden" name="idetablissement" 
                       value="<?= htmlspecialchars($post['id_etablissement']); ?>" readonly>

                <?php if (!empty($mess)): ?>
                    <?php foreach ($mess as $message): ?>
                        <h3><?= htmlspecialchars($message) ?></h3>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="modification-container-form-bouton">
                    <button type="submit" class="btn btn-primary" name="etablissementmodifier">Modifier</button>
                </div>
            </form>

            <!-- Lien de retour -->
            <a href="?url=listcapacite&id=<?= htmlspecialchars($post['id_etablissement']); ?>" style="color:blue;">
                <div>Retour</div>
            </a>

            <!-- Formulaire de suppression -->
            <form action="?url=supprimerEtablissement&id=<?= isset($_GET['id_etablissement']) ? htmlspecialchars($_GET['id_etablissement']) : ''; ?>" 
                  method="POST" 
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet établissement ?');">
                <input type="hidden" name="delete_idetablissement" value="<?= htmlspecialchars($post['id_etablissement']); ?>">
                <button type="submit" name="delete_etablissement">Supprimmer</button>
            </form>
        </div>
    </section>
<?php endif; ?>
