<?php
// Vérifiez si une session est déjà active avant d'appeler session_start()

// Titre de la page
$titre = "{$post['lieu_etablissement']}";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="public/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/fontawesome/css/all.css">
    <link rel="stylesheet" href="public/fontawesome/css/fontawesome.css">
    <link rel="stylesheet" href="public/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/dist/aos.css">
    <script src="public/bootstrap-5.0.2-dist/js/bootstrap.bundel.js"></script>

    <script src="public/bootstrap/js/bootstrap.bundle.js"></script>
    <title><?= $titre ?></title>
</head>
<body>
    <section class="modif">
        <nav class="left-nav">
            <div class="left-nav-profile">
                <h2><?php echo($post['type_etablissement']) ?></h2>
                <h4><?php echo($post['lieu_etablissement']) ?></h4>
            </div>
            <ul class="left-nav-list">
                <!-- Autres éléments de la navigation -->
             </ul>
        </nav>
    </section>
