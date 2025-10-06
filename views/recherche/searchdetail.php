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
$titre = "Détail de vos recherches ";
require_once 'views/layouts/header.php';


?>


<div class="container">
    <h2>Détails</h2>

    <?php if($source == "Capacitedaccueil" || $source == "capacitedaccueil"){ ?>
        <p><strong>Source : </strong>Capacité d'accueil</p>
        <?php if (!empty($detail['nom'])): ?>
    <p><strong>Nom de la salle :</strong> <?= html_entity_decode($detail['nom'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if (!empty($detail['utilisation'])): ?>
    <p><strong>Salle utilisée :</strong> <?= html_entity_decode($detail['utilisation'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if (!empty($detail['effectif_salle'])): ?>
    <p><strong>Effectif :</strong> <?= html_entity_decode($detail['effectif_salle'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if (!empty($detail['hauteur'])): ?>
    <p><strong>Hauteur de la salle :</strong> <?= html_entity_decode($detail['hauteur'], ENT_QUOTES, 'UTF-8') ?> m.</p>
<?php endif; ?>
<?php if (!empty($detail['longueur'])): ?>
    <p><strong>Longueur de la salle :</strong> <?= html_entity_decode($detail['longueur'], ENT_QUOTES, 'UTF-8') ?> m.</p>
<?php endif; ?>
<?php if (!empty($detail['largeur'])): ?>
    <p><strong>Largeur de la salle :</strong> <?= html_entity_decode($detail['largeur'], ENT_QUOTES, 'UTF-8') ?> m.</p>
<?php endif; ?>
<?php if (!empty($detail['etat'])): ?>
    <p><strong>Etat de la salle :</strong> <?= html_entity_decode($detail['etat'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if (!empty($detail['description'])): ?>
    <p><strong>Description :</strong> <?= html_entity_decode($detail['description'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?> 
<?php } elseif($source == "Activite" || $source == "activite") { ?>
    <p><strong>Source : </strong>Activité</p>
    <?php if (!empty($detail['type'])): ?>
        <p><strong>Type d'activité :</strong> <?= html_entity_decode($detail['type'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['activite'])): ?>
        <p><strong>Activité :</strong> <?= html_entity_decode($detail['activite'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['sousact'])): ?>
        <p><strong>Sous-activité :</strong> <?= html_entity_decode($detail['sousact'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['produit'])): ?>
        <p><strong>Produit :</strong> <?= html_entity_decode($detail['produit'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['pcop'])): ?>
        <p><strong>Description :</strong> <?= html_entity_decode($detail['pcop'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['compte'])): ?>
        <p><strong>Numéro du compte :</strong> <?= html_entity_decode($detail['compte'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['montant'])): ?>
        <p><strong>Montant :</strong> <?= html_entity_decode($detail['montant'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['realise'])): ?>
        <p><strong>Activité réalisé :</strong> <?= html_entity_decode($detail['realise'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['encours'])): ?>
        <p><strong>Activité en cours :</strong> <?= html_entity_decode($detail['encours'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
<?php } elseif($source == "Materiels" || $source == "materiel") { ?>
    <p><strong>Source : </strong>Matériels</p>
    <?php if (!empty($detail['designation'])): ?>
        <p><strong>Désignation :</strong> <?= html_entity_decode($detail['designation'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['type'])): ?>
        <p><strong>Type du matériel :</strong> <?= html_entity_decode($detail['type'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['etat'])): ?>
        <p><strong>Etat du matériel :</strong> <?= html_entity_decode($detail['etat'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['specification'])): ?>
        <p><strong>Spécification technique du matériel :</strong> <?= html_entity_decode($detail['specification'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['unite'])): ?>
        <p><strong>Unité du matériel :</strong> <?= html_entity_decode($detail['unite'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['quantite'])): ?>
        <p><strong>Quantité du matériel :</strong> <?= html_entity_decode($detail['quantite'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['observation'])): ?>
        <p><strong>Observation sur les matériels :</strong> <?= html_entity_decode($detail['observation'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
<?php } elseif($source == "Metierporteur" || $source == "metierporteur") { ?>
    <p><strong>Source : </strong>Métier porteur</p>
    <?php if (!empty($detail['nouveau'])): ?>
        <p><strong>Nouveau métier :</strong> <?= html_entity_decode($detail['nouveau'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <p><strong>Type de formation :</strong> 
        <?php
            $types = []; // Tableau pour stocker les valeurs valides

            // Vérification et ajout des valeurs non vides et différentes de "néant"
            if (!empty($detail['type1']) && strtolower(trim($detail['type1'])) !== " ") {
                $types[] = html_entity_decode($detail['type1'], ENT_QUOTES, 'UTF-8');
            }
            if (!empty($detail['type2']) && strtolower(trim($detail['type2'])) !== " ") {
                $types[] = html_entity_decode($detail['type2'], ENT_QUOTES, 'UTF-8');
            }
        
        // Afficher uniquement si au moins une valeur est valide
        if (!empty($types)): ?>
            <?= implode(' , ', $types); ?>
        <?php endif; ?>
    </p>


    <?php if (!empty($detail['motif'])): ?>
    <p><strong>Motif :</strong> <?= html_entity_decode($detail['motif'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?> 
<?php if (!empty($detail['prevision'])): ?>
    <p><strong>Prévision :</strong> <?= html_entity_decode($detail['prevision'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?> 
<?php if (!empty($detail['infrastructure'])): ?>
    <p><strong>Infrastructure :</strong> <?= html_entity_decode($detail['infrastructure'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?> 
<?php if (!empty($detail['agrement'])): ?>
    <p><strong>Agreement :</strong> <?= html_entity_decode($detail['agrement'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?> 
<?php if (!empty($detail['formateur'])): ?>
    <p><strong>Formateur :</strong> <?= html_entity_decode($detail['formateur'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?> 
<?php if (!empty($detail['materiel'])): ?>
    <p><strong>Materiel :</strong> <?= html_entity_decode($detail['materiel'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?> 
<?php } elseif($source == "Region" || $source == "region") { ?>
    <p><strong>Source : </strong>Région</p>
    <?php if (!empty($detail['nom'])): ?>
        <p><strong>Nom du région :</strong> <?= html_entity_decode($detail['nom'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>


    
    
    <?php } elseif($source == "Formateur" || $source == "formateur") { ?>
    <p><strong>Source : </strong>Formateur</p>
    <?php if (!empty($detail['im'])): ?>
        <p><strong>Immatricule :</strong> <?= html_entity_decode($detail['im'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['nom'])): ?>
        <p><strong>Nom :</strong> <?= html_entity_decode($detail['nom'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['genre'])): ?>
        <p><strong>Genre :</strong> <?= html_entity_decode($detail['genre'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <p><strong>Numéro téléphone :</strong> 
        <?php
            $contacts = []; // Tableau pour stocker les valeurs valides

            // Vérification et ajout des valeurs non vides et différentes de "néant"
            if (!empty($detail['telma']) && strtolower(trim($detail['telma'])) !== "néant") {
                $contacts[] = html_entity_decode($detail['telma'], ENT_QUOTES, 'UTF-8');
            }
            if (!empty($detail['airtel']) && strtolower(trim($detail['airtel'])) !== "néant") {
                $contacts[] = html_entity_decode($detail['airtel'], ENT_QUOTES, 'UTF-8');
            }
            if (!empty($detail['orange']) && strtolower(trim($detail['orange'])) !== "néant") {
                $contacts[] = html_entity_decode($detail['orange'], ENT_QUOTES, 'UTF-8');
            }

            // Afficher uniquement si au moins une valeur est valide
            if (!empty($contacts)): ?>
                <?= implode(' , ', $contacts); ?>
            <?php endif; ?>
    </p>

    <?php if (!empty($detail['diplome'])): ?>
        <p><strong>Diplôme :</strong> <?= html_entity_decode($detail['diplome'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['matiere'])): ?>
        <p><strong>Matière enseigné :</strong> <?= html_entity_decode($detail['matiere'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['volhor'])): ?>
        <p><strong>Volume horaire :</strong> <?= html_entity_decode($detail['volhor'], ENT_QUOTES, 'UTF-8') ?> heures</p>
    <?php endif; ?>



    <?php } elseif($source == "Formation" || $source == "formation") { ?>
    <p><strong>Source : </strong>Formation</p>
    <?php if (!empty($detail['type_formation'])): ?>
        <p><strong>Type de formation :</strong> <?= html_entity_decode($detail['type_formation'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['metier'])): ?>
        <p><strong>Le métier formé :</strong> <?= html_entity_decode($detail['metier'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['effectif'])): ?>
        <p><strong>Effectif des apprenants :</strong> <?= html_entity_decode($detail['effectif'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 

<?php } elseif($source == "Etablissement" || $source == "etablissement") { ?>
    <p><strong>Source : </strong>Etablissement</p>
    <?php if (!empty($detail['type'])): ?>
        <p><strong>Type de l'établissement :</strong> <?= html_entity_decode($detail['type'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 
    <?php if (!empty($detail['lieu'])): ?>
        <p><strong>Lieu de l'établissement :</strong> <?= html_entity_decode($detail['lieu'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?> 

<?php } elseif($source == "Obstacles" || $source == "obstacle") { ?>
    <p><strong>Source : </strong>Obstacles</p>
    <?php if (!empty($detail['probleme'])): ?>
        <p><strong>Problème rencontré :</strong> <?= html_entity_decode($detail['probleme'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['solution'])): ?>
        <p><strong>Solution :</strong> <?= html_entity_decode($detail['solution'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>



    <?php } elseif($source == "Partenaire" || $source == "partenaire") { ?>
    <p><strong>Source : </strong>Partenaire</p>
    <?php if (!empty($detail['nom'])): ?>
        <p><strong>Nom du partenaire :</strong> <?= html_entity_decode($detail['nom'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['intitule'])): ?>
        <p><strong>Intitulé :</strong> <?= html_entity_decode($detail['intitule'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['objectif'])): ?>
        <p><strong>Objectif du partenariat :</strong> <?= html_entity_decode($detail['objectif'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['duree'])): ?>
        <p><strong>Durée du partenariat :</strong> <?= html_entity_decode($detail['duree'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['debut'])): ?>
        <p><strong>Début du partenariat :</strong> <?= html_entity_decode($detail['debut'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['fin'])): ?>
        <p><strong>Fin du partenariat :</strong> <?= html_entity_decode($detail['fin'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['app'])): ?>
        <p><strong>Appréciation :</strong> <?= html_entity_decode($detail['app'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['realisation'])): ?>
        <p><strong>Réalisation :</strong> <?= html_entity_decode($detail['realisation'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['actencours'])): ?>
        <p><strong>Activité en cours :</strong> <?= html_entity_decode($detail['actencours'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($detail['prevision'])): ?>
        <p><strong>Prévision :</strong> <?= html_entity_decode($detail['prevision'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
<?php } ?>




    <a href="?url=recherche">Retour</a>
</div>
