<?php    $titre="Bienvenue";
    require_once ('views/layouts/head.php');

      
session_start();  // Démarrer la session

// if (isset($_SESSION['utilisateur_connecte']) && $_SESSION['utilisateur_connecte'] === true) {
//     // L'utilisateur est connecté, afficher la page
//     echo "Bienvenue, " . $_SESSION['immatricule'] . " !";
// }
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

<h1>Bienvenue <?php echo $_SESSION['immatricule'] ?> </h1>
<a href="?url=etablissement">Veuiller le bienvene</a>