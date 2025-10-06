<?php
    $titre="CONNEXION";
    require_once ('views/layouts/head.php');
?>


<section class="connexion">
    <div class="connexion-container">
        <div class="connexion-container-form">
        
            <h3 class=" ">Connexion</h3>
            <form method="post" action="">
                <!-- Immatricule -->
                <div class=" connexion-container-form-bloc">
                    <label for="immatricule" class="form-label">Immatricule</label>
                    <input type="text" class="form-control" id="immatricule" name="immatricule" placeholder="Entrez votre immatricule">
                </div>
                <!-- Mot de passe -->
                <div class=" connexion-container-form-bloc">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="mdp" placeholder="Entrez votre mot de passe">
                </div>
                <div class="connexion-container-form-bloc-alert">
                    <?php if($mess){ ?>
                        <?php foreach($mess as $message){?>
                            <?php echo $message ?>

                        <?php } ?>    

                    <?php }?>
                    </div>  

                <!-- Bouton de connexion -->
                <button type="submit" class="btn btn-primary w-100 connexion-container-form-bloc" name="connexion">Se connecter</button>
                <a href="?url=inscription">S'inscrire</a>
            </form>
        </div>
    </div>
    
</section>