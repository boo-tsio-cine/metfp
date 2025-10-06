<?php
    $titre="INSCRIPTION";
    require_once ('views/layouts/head.php');
?>


<section class="inscription">
    
        <div class=" inscription-container">
            <div class="inscription-container-page">
                <h2 class="">Formulaire d'inscription</h2>
                <form action="" method="post" class="inscription-container-page-form">
                    <!-- Nom -->
                    <div class="inscription-container-page-form-detail">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" placeholder="Entrez votre nom" name="nom">
                    </div>
                    
                    <!-- Prénom -->
                    <div class="inscription-container-page-form-detail">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" placeholder="Entrez votre prénom" name="prenom">
                    </div>
                    
                
                    <!-- Immatricule -->
                    <div class="inscription-container-page-form-detail">
                        <label for="immatricule" class="form-label">Immatricule</label>
                        <input type="text" class="form-control" id="immatricule" placeholder="Entrez votre immatricule" name="immatricule">
                    </div>
                    
                    <!-- Département -->
                    <div class="inscription-container-page-form-detail">
                        <label for="departement" class="form-label">Département</label>
                        <input type="text" class="form-control" id="departement" placeholder="Entrez votre département" name="departement">
                    </div>
                    
                    <!-- Numéro de téléphone -->
                    <div class="inscription-container-page-form-detail">
                        <label for="telephone" class="form-label">Numéro de téléphone</label>
                        <input type="tel" class="form-control" id="telephone" placeholder="Entrez votre numéro de téléphone" name="numberphone">
                    </div>
                    
                    <!-- Mot de passe -->
                    <div class="inscription-container-page-form-detail ">
                        <div>
                        <label for="motDePasse" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="motDePasse" placeholder="Entrez votre mot de passe" name="pass">
                    
                        </div>
                        <div> <label for="validationMotDePasse" class="form-label">Confirmez le mot de passe</label>
                                <input type="password" class="form-control" id="validationMotDePasse" placeholder="Confirmez votre mot de passe" name="validpass"></div>
                        
                    </div>
                    
                    <!-- Validation mot de passe -->
                    <div class="inscription-container-page-form-detail ">
                    
                    </div>
                    <div class="inscription-container-page-form-detail-alert">
                    <?php if($mess){ ?>
                        <?php foreach($mess as $message){?>
                            <?php echo $message ?>

                        <?php } ?>    

                    <?php }?>
                    </div>
                    <!-- Bouton de soumission -->
                    <div class="inscription-container-page-form-detail ">
                        <button type="submit" name="inscr" class="inscription-container-page-form-detail-button">S'inscrire</button>
                        <a href="?url=connexion">Connexion</a>
                    </div>
                </form>
            </div>
        </div>
</section>