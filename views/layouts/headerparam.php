<?php
// Vérifier si $post est défini et s'assurer que c'est un tableau
if (!isset($post) || !is_array($post)) {
    $post = [];
}

// Initialisation des variables avec des valeurs par défaut
$lieu_etablissement = isset($post['lieu_etablissement']) ? html_entity_decode($post['lieu_etablissement']) : 'Inconnu';
$type_etablissement = isset($post['type_etablissement']) ? html_entity_decode($post['type_etablissement']) : 'Inconnu';
$id_etablissement = isset($post['id_etablissement']) ? intval($post['id_etablissement']) : 0;

$titre = "$lieu_etablissement";


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/dist/aos.css">
    <script src="public/bootstrap-5.0.2-dist/js/bootstrap.bundel.js"></script>

    <script src="public/bootstrap/js/bootstrap.bundle.js"></script>
    <title><?= $titre ?></title>
</head>
<body>
    <section class="list-detail">
    <nav class="navbar navbar-expand-lg navbar-dark  list-detail-nav">
    <div class="container-fluid">
        <!-- Nom et lien de l'établissement -->
        <a class="navbar-brand" href="?url=modifieretablissement&idetablissement=<?= $id_etablissement ?>">
            <h2 class=""><?= $type_etablissement ?></h2>
            <small><?php echo html_entity_decode($lieu_etablissement) ?></small>
        </a>

        <!-- Bouton pour les écrans mobiles -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Liens de navigation -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav list-detail-nav-ul ms-auto">
                <li class="nav-item">
                    <a href="?url=listcapacite&id=<?= $id_etablissement ?>" class="nav-link">Capacité</a>
                </li>
                <li class="nav-item">
                    <a href="?url=listmetierporteur&id=<?= $id_etablissement ?>" class="nav-link">Métier porteur</a>
                </li>
                <li class="nav-item">
                    <a href="?url=listobstacle&id=<?= $id_etablissement ?>" class="nav-link">Obstacles</a>
                </li>
                <li class="nav-item">
                    <a href="?url=listpartenaire&id=<?= $id_etablissement ?>" class="nav-link">Partenaire</a>
                </li>
                <li class="nav-item">
                    <a href="?url=listformation&id=<?= $id_etablissement ?>" class="nav-link">Formation</a>
                </li>
                <li class="nav-item">
                    <a href="?url=listformateur&id=<?= $id_etablissement ?>" class="nav-link">Formateur</a>
                </li>
                <li class="nav-item">
                    <a href="?url=listmateriel&id=<?= $id_etablissement ?>" class="nav-link">Matériels</a>
                </li>
                <li class="nav-item">
                    <a href="?url=listactivite&id=<?= $id_etablissement ?>" class="nav-link">Activité</a>
                </li>
                <li class="nav-item">
                    <a href="?url=etablissement" class="nav-link text-warning list-detail-nav-retour ">Retour</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

