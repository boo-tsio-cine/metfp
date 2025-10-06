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
$titre = "Notification";
require_once 'views/layouts/header.php';


 ?>
 <?php
// Afficher les notifications récupérées
$notifications = $this->post->shownotification();
?>

<!-- Bouton pour générer les notifications manuellement -->
    <!-- <form method="post" action="index.php?controller=EtablissementController&action=genererNotifications">
        <button type="submit">Générer les notifications</button>
    </form> -->

<!-- Affichage des notifications existantes -->
<section class="notification">
    
    <h2 class="notification-title">Notifications </h2>
  

    <?php if ($notifications): ?>
        <ul>
            <?php foreach ($notifications as $notification): ?>
                <!-- <li id="notification-<?php echo $notification['id']; ?>">
                    <?php if ($notification['lu'] == 0): ?>
                        <form action="" method="post">
                            <input type="hidden" name="id_notif" value="<?php echo $notification['id']; ?>">
                            <button type="submit" name="lu" value="1">Marquer comme lu</button>
                        </form>
                    <?php else: ?>
                        <strong>Message vu</strong>
                    <?php endif; ?>
                    <strong><?php echo $notification['message']; ?></strong><br>
                    <?php echo $notification['date_creation']; ?>
                </li> -->

                <p class="notification-<?php echo $notification['id']; ?>"><?php if ($notification['lu'] == 0): ?>
                        <form action="" method="post">
                            <input type="hidden" name="id_notif" value="<?php echo $notification['id']; ?>">
                            <div class="d-flex notification-gap">
                            
                                <button type="submit" name="lu" value="1" ><div class="notification-info">Marquer comme lu</div></button>
                                <strong><?php echo $notification['message']; ?><?php echo $notification['date_creation']; ?></strong>
                            </div>
                        </form>
                    <?php else: ?>
                    <div class="d-flex notification-gap">
                        <strong><div class="notification-info"> Message vu</div></strong>
                        <p><?php echo $notification['message']; ?><?php echo $notification['date_creation']; ?></p>
                    </div>
                    <?php endif; ?></p>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Aucune notification disponible.</p>
    <?php endif; ?>
</section>

<script>
    // Fonction pour marquer la notification comme lue
    function markAsRead(notificationId) {
        // Envoi de la requête AJAX pour marquer la notification comme lue
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "mark_as_read.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Si la notification est marquée comme lue avec succès
                // Mettre à jour le texte du bouton
                document.getElementById("notification-" + notificationId).querySelector('button').style.display = 'none'; // Masquer le bouton
                var strongTag = document.createElement('strong');
                strongTag.innerText = 'Message vu'; // Créer un nouvel élément <strong> avec le texte "Message vu"
                document.getElementById("notification-" + notificationId).insertBefore(strongTag, document.getElementById("notification-" + notificationId).querySelector('strong')); // Ajouter "Message vu" avant le message
            }
        };
        xhr.send("id=" + notificationId);
    }
</script>


 <!-- Ajouter ces balises avant la fermeture de la balise </body> -->
 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

<script src="path/to/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>


<script src="public/fontawesome/js/all.css"></script>
    <script src="public/fontawesome/js/all.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.css"></script>
    <script src="public/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="public/js/deconnect.js"></script>
</body>

<!-- <?php require_once 'views/layouts/footer.php' ?> -->