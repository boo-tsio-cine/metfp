<?php
// session_start(); // Démarrage de la session
require 'views/layouts/test.php';
?>


<?php
    // Vérifie si la clé 'immatricule' existe dans la session
    if (isset($_SESSION['immatricule'])) {
        echo htmlspecialchars($_SESSION['immatricule']); // Affiche l'immatricule en le sécurisant
    } else {
        echo "Aucun immatricule dans la session.";
    }
    ?>