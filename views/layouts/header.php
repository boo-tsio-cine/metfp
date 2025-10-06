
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
    <link rel="stylesheet" href="public/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/dist/aos.css">

    <link rel="stylesheet" href="">
    <script src="public/bootstrap-5.0.2-dist/js/bootstrap.bundel.js"></script>

    <!-- <script src="public/bootstrap/js/bootstrap.bundle.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
 
    <title><?= $titre ?></title>
    
</head>
<body>
<section class="deconnexion">
        <p>Êtes-vous sûr de vouloir vous déconnecter ?</p>
        <div class="btn-group">
            <a href="?url=deconnexion" class="btn btn-danger">Confirmer</a>
            <button class="btn-cancel">Annuler</button>
        </div>
    </section>

    <nav class="navbar navbar-expand-sm navbar-dark nav">
    <div class="container-fluid">
        <a class="navbar-brand" href="?url=etablissement">
            <img src="public/image/119987966_118385016677206_7670721678131540542_n.png" alt="" style="width:2rem; height:2rem">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="?url=etablissement">Etablissement</a>
                </li>
                <li class="nav-item">
             
                    <a href="?url=notifications" class="nav-link">

                    <?php if($nbrnotif===0): ?>
                        <i class="fas fa-bell">
                           
                            
                           </i> 
                        Notifications
                    <?php else: ?>
                        <i class="fas fa-bell">
                        <?= $nbrnotif ?>
                        </i> 
                        <b>Notifications</b>
                    <?php endif; ?>

                    </a>

                </li>
<!--                
                <li class="nav-item">
                    <a class="nav-link" href="?url=recherche">Recherche</a>
                                
                

                </li> -->
               
            </ul>
        </div>
        <div class="nav-profil ">
            <li class="nav-item">
                <b style="color:white"><?php echo isset($_SESSION['nom_utilisateur']) ? htmlspecialchars($_SESSION['nom_utilisateur']) : ''; ?></b>
            </li>
            <li>
                <button class="deconnecte"><i class="fas fa-sign-out-alt "></i></button>
                <!-- Déconnexion -->
            </li>
        </div>
    </div>
</nav>