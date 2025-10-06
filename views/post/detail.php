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
   $titre = "Détail";
   require_once 'views/layouts/header.php';
   // Les variables GET (par exemple pour filtrer)
$type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : '';
$lieu = isset($_GET['lieu']) ? htmlspecialchars($_GET['lieu']) : '';
$region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : '';
$idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;

   

?>
<h1 class="detail-entete"><?php echo html_entity_decode($post['type_etablissement'],ENT_QUOTES,'UTF-8' ) . " " . html_entity_decode($post['lieu_etablissement'], ENT_QUOTES,'UTF-8'); ?></h1>

<div class="detail-espace">
  
    <div class="">
        <h2 class="detail-title">Liste des activités</h2>
        <div class="detail-para">

            <!-- Affichage des informations de l'établissement -->
                <?php if ($post): ?>
                    
                
                <form action="listcapacite.php" method="get">
                    <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                    <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                    <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
                </form>
                    <?php else: ?>
                <p>Aucun établissement trouvé pour cet ID.</p>
                    <?php endif; ?>
        
    
            <!-- Affichage des capacités d'accueil -->
          
            <div class="">
               
                <div>
                    <?php if (!empty($activite)): ?>
                        <?php foreach ($activite as $activites): ?>
                            <p class="">
                                Le type d'action identifié est 
                                <?php if ($activites['type_activite'] !== "néant") { ?>
                                    <span class="detail-para-typeactivite"><?php echo html_entity_decode($activites['type_activite'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php } ?>.
    
                                <?php if ($activites['activite'] !== "néant") { ?>
                                    La principale activité menée concerne 
                                    <span class="detail-para-miniscule"><?php echo html_entity_decode($activites['activite'], ENT_QUOTES, 'UTF-8'); ?></span>,
                                <?php } ?>
    
                                <?php if ($activites['sous_activite'] !== "néant") { ?>
                                    tandis qu'une sous-activité est définie comme  
                                    <span class="detail-para-miniscule"><?php echo htmlspecialchars_decode($activites['sous_activite'], ENT_QUOTES); ?></span>.
                                <?php } ?>
    
                                <?php if ($activites['produit'] !== "néant") { ?>
                                    L'objectif poursuivi est 
                                    <span class="detail-para-miniscule"><?php echo html_entity_decode($activites['produit'], ENT_QUOTES, 'UTF-8'); ?></span>.
                                <?php } ?>
    
                                <?php if ($activites['compte'] !== "néant") { ?>
                                    Les ressources sont gérées sous le compte 
                                    <?php echo html_entity_decode($activites['compte'], ENT_QUOTES, 'UTF-8'); ?>,
                                <?php } ?>
    
                                <?php if ($activites['libelle_pcop'] !== "néant") { ?>
                                    correspondant à la catégorie 
                                    <span class="detail-para-miniscule"><?php echo html_entity_decode($activites['libelle_pcop'], ENT_QUOTES, 'UTF-8'); ?></span>.
                                <?php } ?>
    
                                <?php if ($activites['montant'] !== "néant") { ?>
                                    Concernant les dépenses et l'exécution, le montant prévu s'élève à 
                                    <?php echo html_entity_decode($activites['montant'], ENT_QUOTES, 'UTF-8'); ?>,
                                <?php } ?>
    
                                <?php if ($activites['realise'] !== "néant") { ?>
                                    avec une réalisation de 
                                    <?php echo html_entity_decode($activites['realise'], ENT_QUOTES, 'UTF-8'); ?>
                                <?php } ?>
    
                                <?php if ($activites['encours'] !== "néant") { ?>
                                    et un montant en cours de 
                                    <span class="detail-para-miniscule"><?php echo html_entity_decode($activites['encours'], ENT_QUOTES, 'UTF-8'); ?></span>.
                                <?php } ?>
    
                             </p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9">Aucune activité trouvée.</td></tr>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="detail-espace">

    <div class="">

        <h2 class="detail-title">Liste des capacités d'accueil</h2>
        <div class="detail-para">

            <!-- Affichage des informations de l'établissement -->
            <?php if ($post): ?>
              
                <form action="listcapacite.php" method="get">
                    <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                    <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                    <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
                </form>
            <?php else: ?>
                <p>Aucun établissement trouvé pour cet ID.</p>
            <?php endif; ?>
    
            <!-- Affichage des capacités d'accueil -->
          
            <div class="">
              
                
                    <?php if (!empty($capacites)): ?>
                        <?php foreach ($capacites as $capacite): ?>
                            
    
                            <p>
                            
                                La salle <span class="detail-para-salle"> <?php echo html_entity_decode($capacite['nom_salle'], ENT_QUOTES, 'UTF-8'); ?></span>, utilisée comme<span class="detail-para-salle"> <?php echo html_entity_decode($capacite['utilisation_salle'], ENT_QUOTES, 'UTF-8'); ?></span>, présente les caractéristiques suivantes : <br>
                                <ul>
                                    <li>
                                        Dimensions : <?php echo html_entity_decode($capacite['longueur_salle'], ENT_QUOTES, 'UTF-8'); ?> mètres de longueur, <?php echo html_entity_decode($capacite['largeur_salle'], ENT_QUOTES, 'UTF-8'); ?> mètres de largeur et <?php echo html_entity_decode($capacite['hauteur_salle'], ENT_QUOTES, 'UTF-8'); ?> mètres de hauteur.</li>
                                    <li>
                                         Capacité d'accueil : Elle peut accueillir jusqu'à <?php echo html_entity_decode($capacite['effectif_salle'], ENT_QUOTES, 'UTF-8'); ?> personnes.
    
                                    </li>
                                    <li>
                                         État : La salle est en <span class="detail-para-miniscule"><?php echo html_entity_decode($capacite['etat'], ENT_QUOTES, 'UTF-8'); ?></span>  état
                                    </li>
                                </ul>
                                
                            </p>
                                                <?php endforeach; ?>
                                                <?php else: ?>
                <tr><td colspan="9">Aucune capacité d'accueil trouvée.</td></tr>
            <?php endif; ?>
              
        </div>
        </div>

    </div>
</div>
<div class="detail-espace">
   
    <div class="">
        <h2 class="detail-title">Liste des formateurs</h2>
            <div class="detail-para">

                <!-- Affichage des informations de l'établissement -->
                <?php if ($post): ?>
                   
                    
                    <form action="listcapacite.php" method="get">
                        <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                        <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                        <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
                    </form>
                <?php else: ?>
                    <p>Aucun établissement trouvé pour cet ID.</p>
                <?php endif; ?>
        
                <!-- Affichage des capacités d'accueil -->
              
               
        
                        <?php if (!empty($formateurs)): ?>
                                <?php foreach ($formateurs as $formateur): ?>
                           
        
                            <p>
        
                            Le formateur 
                                <?php if ($formateur['nom_formateur'] !== "néant") { ?>
                                    <span class="detail-para-nom"><?php echo html_entity_decode($formateur['nom_formateur']); ?></span>
                                <?php } ?>
                                <?php if ($formateur['prenom_formateur'] !== "néant") { ?>
                                    <span class="detail-para-prenom"><?php echo html_entity_decode($formateur['prenom_formateur'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php } ?>
                                <?php if ($formateur['im'] !== "néant") { ?>
                                    qui a le matricule <?php echo html_entity_decode($formateur['im'], ENT_QUOTES, 'UTF-8'); ?>,
                                <?php } ?>
                                <?php if ($formateur['genre'] !== "néant") { ?>
                                    <?php 
                                        $genre = html_entity_decode($formateur['genre'], ENT_QUOTES, 'UTF-8'); 
                                        $genre_formate = ($genre === "male") ? "un homme" : (($genre === "femme") ? "une femme" : "non spécifié");
                                    ?>
                                    Il s'agit <?php echo $genre_formate; ?>.
                                <?php } ?>
        
                                <?php if ($formateur['diplome'] !== "néant") { ?>
                                    Il est titulaire d’un <span class="detail-para-majuscule"><?php echo html_entity_decode($formateur['diplome'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php } ?>
                                <?php if ($formateur['matiere'] !== "néant") { ?>
                                    et enseigne la matière <?php echo html_entity_decode($formateur['matiere'], ENT_QUOTES, 'UTF-8'); ?>.
                                <?php } ?>
        
                                <?php if ($formateur['specialite'] !== "néant") { ?>
                                    avec une spécialité en <?php echo html_entity_decode($formateur['specialite'], ENT_QUOTES, 'UTF-8'); ?>.
                                <?php } else { ?>
                                    mais <?php echo ($formateur['genre'] === "male") ? "il" : "elle"; ?> n'a pas encore de spécialité.
                                <?php } ?>
        
                                Contacts :
                                <?php 
                                $contacts = [];
                                if ($formateur['orange'] !== "néant") {
                                    $contacts[] = html_entity_decode($formateur['orange']);
                                }
                                if ($formateur['airtel'] !== "néant") {
                                    $contacts[] = html_entity_decode($formateur['airtel']);
                                }
                                if ($formateur['telma'] !== "néant") {
                                    $contacts[] = html_entity_decode($formateur['telma']);
                                }
                                echo implode(", ", $contacts) . ".";
                                ?>
        
                                <?php if ($formateur['volumehoraire'] !== "néant") { ?>
                                    Volume horaire hebdomadaire : <?php echo html_entity_decode($formateur['volumehoraire'], ENT_QUOTES, 'UTF-8'); ?>.
                                <?php } ?>
        
                            </p>
                                <?php endforeach; ?>
                            <?php else: ?>
                    <tr><td colspan="9">Aucun formateur trouvée.</td></tr>
                <?php endif; ?>
                   
                    
          
            </div>

    </div>
</div>

<div class="detail-espace">
   
    <div class="">
        <h2 class="detail-title">Liste des formations</h2>
        <div class="detail-para">
        <!-- Affichage des informations de l'établissement -->
        <?php if ($post): ?>
          
            <form action="listcapacite.php" method="get">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
            </form>
        <?php else: ?>
            <p>Aucun établissement trouvé pour cet ID.</p>
        <?php endif; ?>

        <!-- Affichage des capacités d'accueil -->
      
        <?php if (!empty($formation)): ?>
        <?php foreach ($formation as $formations): ?>
            

            <p>
    Le métier est 
    <?php 
    echo ($formations['metier'] !== "néant") 
        ? html_entity_decode($formations['metier'], ENT_QUOTES, 'UTF-8') 
        : "inconnu"; 
    ?>,

    le type de formation est 
    <span class="detail-para-typeactivite">
    <?php 
    echo ($formations['type_formation'] !== "néant") 
        ? html_entity_decode($formations['type_formation'], ENT_QUOTES, 'UTF-8') 
        : "inconnu"; 
    ?>,
    </span>

    et l'effectif prévu des apprenants est de 
    <?php 
    echo ($formations['prevision_effectif'] !== "néant") 
        ? html_entity_decode($formations['prevision_effectif'], ENT_QUOTES, 'UTF-8') 
        : "inconnu"; 
    ?> apprenants. 

    L’effectif formé se compose de 
    <?php 
    echo ($formations['realisation_homme'] !== "néant") 
        ? html_entity_decode($formations['realisation_homme'], ENT_QUOTES, 'UTF-8') . " hommes" 
        : "un nombre d'hommes non précisé"; 
    ?> et 
    <?php 
    echo ($formations['realisation_femme'] !== "néant") 
        ? html_entity_decode($formations['realisation_femme'], ENT_QUOTES, 'UTF-8') . " femmes" 
        : "un nombre de femmes non précisé"; 
    ?>.

    La formation a eu lieu le 
    <?php 
echo ($formations['date_debut'] !== "néant" && $formations['date_fin'] !== "néant") 
    ? html_entity_decode($formations['date_debut'], ENT_QUOTES, 'UTF-8') . 
      " jusqu'à " . 
      html_entity_decode($formations['date_fin'], ENT_QUOTES, 'UTF-8') 
    : "Période non précisée"; 
?>
, en partenariat avec 
    <?php 
    echo ($formations['partenaire'] !== "néant") 
        ? html_entity_decode($formations['partenaire'], ENT_QUOTES, 'UTF-8') 
        : "un partenaire non spécifié"; 
    ?>.
</p>

        
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucune formation trouvée.</p>
        <?php endif; ?>
            </div>

    </div>
</div>

<div class="detail-espace">
  
    <div class="">
        <h2 class="detail-title">Liste des matériels</h2>
        <div class="detail-para">

        <!-- Affichage des informations de l'établissement -->
        <?php if ($post): ?>
         
            <form action="listcapacite.php" method="get">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
            </form>
        <?php else: ?>
            <p>Aucun établissement trouvé pour cet ID.</p>
        <?php endif; ?>

        <!-- Affichage des capacités d'accueil -->
      
        <?php if (!empty($materiel)): ?>
            <?php foreach ($materiel as $materiels): ?>
                <p>
        Le type de matériel est <span class="detail-para-typeactivite">
        <?php 
        echo ($materiels['type_materiel'] !== "néant") ? html_entity_decode($materiels['type_materiel'], ENT_QUOTES, 'UTF-8') : "inconnu"; 
        ?></span>,

        la désignation est <span class="detail-para-miniscule">
        <?php 
        echo ($materiels['designation_materiel'] !== "néant") ? html_entity_decode($materiels['designation_materiel'], ENT_QUOTES, 'UTF-8') : "inconnu"; 
        ?></span> ,

        la spécification technique est  <span class="detail-para-miniscule">
        <?php 
        echo ($materiels['specification_technique_materiel'] !== "néant") ? html_entity_decode($materiels['specification_technique_materiel'], ENT_QUOTES, 'UTF-8') : "inconnue";
        ?></span> ,

        l'unité est  <span class="detail-para-miniscule">
        <?php 
        echo ($materiels['unite_materiel'] !== "néant") ? html_entity_decode($materiels['unite_materiel'], ENT_QUOTES, 'UTF-8') : "inconnue"; 
        ?></span>,

        la quantité est de  <span class="detail-para-miniscule">
        <?php 
        echo ($materiels['quantite_materiel'] !== "néant") ? html_entity_decode($materiels['quantite_materiel'], ENT_QUOTES, 'UTF-8') : "inconnue"; 
        ?></span>,

        l'état est  <span class="detail-para-miniscule">
        <?php 
        echo ($materiels['etat_materiel'] !== "néant") ? html_entity_decode($materiels['etat_materiel'], ENT_QUOTES, 'UTF-8') : "inconnu"; 
        ?></span>,

        et l'observation est : <span class="detail-para-miniscule">
        <?php 
        echo ($materiels['observations_materiel'] !== "néant") ? html_entity_decode($materiels['observations_materiel'], ENT_QUOTES, 'UTF-8') : "aucune"; 
        ?></span>.
        </p>

            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun matériel trouvé.</p>
        <?php endif; ?>
    </div>

    </div>
</div>

<div class="detail-espace">
  
    <div class="">
        <h2 class="detail-title">Liste des métiers porteurs</h2>
        <div class="detail-para">

        <!-- Affichage des informations de l'établissement -->
        <?php if ($post): ?>
         
            
            <form action="listcapacite.php" method="get">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
            </form>
        <?php else: ?>
            <p>Aucun établissement trouvé pour cet ID.</p>
        <?php endif; ?>

        <!-- Affichage des capacités d'accueil -->
      
                <?php if (!empty($metier)): ?>
                    <?php foreach ($metier as $metiers): ?>
                        <p>
                Le type de formation est  <span class="detail-para-typeactivite">
                <?php echo ($metiers['typeformation1'] !== "néant") ? html_entity_decode($metiers['typeformation1'], ENT_QUOTES, 'UTF-8') : "inconnu"; ?></span>,

                les nouveaux métiers à développer sont <span class="detail-para-miniscule">
                <?php echo ($metiers['nouveaumetier'] !== "néant") ? html_entity_decode($metiers['nouveaumetier'], ENT_QUOTES, 'UTF-8') : "inconnus"; ?></span>,

                le motif de la nouvelle implantation est <span class="detail-para-miniscule">
                <?php echo ($metiers['motif'] !== "néant") ? html_entity_decode($metiers['motif'], ENT_QUOTES, 'UTF-8') : "inconnu"; ?></span>,

                la prévision effectif par vague est de 
                <?php echo ($metiers['prevision'] !== "néant") ? html_entity_decode($metiers['prevision'], ENT_QUOTES, 'UTF-8') : "inconnue"; ?>,

                <?php if($metiers['infrastructure'] === "Non"){
                    echo("il n'y a pas d'infrastructure nécessaire");
                }else{?>
                    
                    l'infrastructure nécessaire est 
                    <?php echo ($metiers['infrastructure'] !== "néant") ? html_entity_decode($metiers['infrastructure'], ENT_QUOTES, 'UTF-8') : "inconnue"; ?>,
                <?php } ?>,

                <?php if($metiers['agrement'] === "Non"){
                    echo("il n'y a pas de filière agréée");
                }else{?>
                l'agrément de filière est 
                <?php echo ($metiers['agrement'] !== "néant") ? html_entity_decode($metiers['agrement'], ENT_QUOTES, 'UTF-8') : "inconnu"; ?>,
                <?php } ?>,

                <?php if($metiers['formateur'] === "Non"){
                    echo("il n'y a pas de formateur");
                }else{?>
                le formateur prévu est 
                <?php echo ($metiers['formateur'] !== "néant") ? html_entity_decode($metiers['formateur'], ENT_QUOTES, 'UTF-8') : "inconnu"; ?>,
                <?php } ?>,

            
                <?php if($metiers['materiel'] === "Non"){
                    echo("il n'y a pas de materiel requis");
                }else{?>
                    et le matériel requis est 
                <?php echo ($metiers['materiel'] !== "néant") ? html_entity_decode($metiers['materiel'], ENT_QUOTES, 'UTF-8') : "inconnu"; ?>.
                <?php } ?>.
            
            </p>

        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun métier porteur trouvé.</p>
    <?php endif; ?>
    </div>


    </div>
</div>

<div class="detail-espace">
 
    <div class="">
        <h2 class="detail-title">Liste des obstacles</h2>
        <div class="detail-para">

        <!-- Affichage des informations de l'établissement -->
            <?php if ($post): ?>

            <form action="listcapacite.php" method="get">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
            </form>
        <?php else: ?>
            <p>Aucun établissement trouvé pour cet ID.</p>
        <?php endif; ?>

        <!-- Affichage des capacités d'accueil -->
      
    <?php if (!empty($obstacle)): ?>
        <?php foreach ($obstacle as $obstacles): ?>
            <p>
    Le problème rencontré était :  <span class="detail-para-miniscule">

        <?php echo ($obstacles['probleme'] !== "néant") ? html_entity_decode($obstacles['probleme'], ENT_QUOTES, 'UTF-8') : "inconnu"; ?>. 
    </span>
    <span class="detail-para-miniscule">
    La solution apportée a été : 
    <?php echo ($obstacles['solution'] !== "néant") ? html_entity_decode($obstacles['solution'], ENT_QUOTES, 'UTF-8') : "non définie"; ?>.
    </span>

    </p>

            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun obstacle trouvé.</p>
        <?php endif; ?>
    </div>


    </div>
</div>


<div class="detail-espace">
    
    <div class="">
        <h2 class="detail-title">Liste des partenaires</h2>
        
        <div class="detail-para">
        <!-- Affichage des informations de l'établissement -->
        <?php if ($post): ?>
      
            <form action="listcapacite.php" method="get">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type_etablissement']); ?>" readonly>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id_etablissement']); ?>" readonly>
                <input type="hidden" name="lieu" value="<?php echo htmlspecialchars($post['lieu_etablissement']); ?>" readonly>
                <input type="hidden" name="region" value="<?php echo htmlspecialchars($post['id_region']); ?>" readonly>
            </form>
        <?php else: ?>
            <p>Aucun établissement trouvé pour cet ID.</p>
        <?php endif; ?>

        <!-- Affichage des capacités d'accueil -->
                <?php if (!empty($partenaire)): ?>
                    <?php foreach ($partenaire as $partenaires): ?>
                    <p>
                Le nom du partenaire est <span class="detail-para-majuscule">

                    <?php echo ($partenaires['nom_partenaire'] !== "néant") ? html_entity_decode($partenaires['nom_partenaire'], ENT_QUOTES, 'UTF-8') : "inconnu"; ?>. 
                </span>

                L'intitulé du partenariat est 
                <?php echo ($partenaires['intitule_partenaire'] !== "néant") ? html_entity_decode($partenaires['intitule_partenaire'], ENT_QUOTES, 'UTF-8') : "non défini"; ?>. 

                L'objectif du partenariat est de <span class="detail-para-miniscule">
                <?php echo ($partenaires['objectif_partenaire'] !== "néant") ? html_entity_decode($partenaires['objectif_partenaire'], ENT_QUOTES, 'UTF-8') : "non défini"; ?>. 
                    </span>
                La durée prévue est de 
                <?php echo ($partenaires['duree_partenaire'] !== "néant") ? html_entity_decode($partenaires['duree_partenaire'], ENT_QUOTES, 'UTF-8') : "inconnue"; ?>, 

                débutant le date de début 
                <?php echo ($partenaires['debut_partenaire'] !== "néant") ? html_entity_decode($partenaires['debut_partenaire'], ENT_QUOTES, 'UTF-8') : "non définie"; ?> 

                et se terminant le date de fin 
                <?php echo ($partenaires['fin_partenaire'] !== "néant") ? html_entity_decode($partenaires['fin_partenaire'], ENT_QUOTES, 'UTF-8') : "non définie"; ?>. 

                L'appréciation du partenariat est : 
                <?php echo ($partenaires['app'] !== "néant") ? html_entity_decode($partenaires['app'], ENT_QUOTES, 'UTF-8') : "non précisée"; ?>. 

                La réalisation du partenariat a donné lieu à : 
                <?php echo ($partenaires['realisation'] !== "néant") ? html_entity_decode($partenaires['realisation'], ENT_QUOTES, 'UTF-8') : "non précisée"; ?>. 

                Actuellement, l'activité en cours est : 
                <?php echo ($partenaires['actencours'] !== "néant") ? html_entity_decode($partenaires['actencours'], ENT_QUOTES, 'UTF-8') : "non précisée"; ?>, 

                et la prévision est : 
                <?php echo ($partenaires['prevision'] !== "néant") ? html_entity_decode($partenaires['prevision'], ENT_QUOTES, 'UTF-8') : "non définie"; ?>.
            </p>

        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun partenaire trouvé.</p>
    <?php endif; ?>
    </div>


    </div>
</div>



<script src="public/fontawesome/js/all.css"></script>
    <script src="public/fontawesome/js/all.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.css"></script>
    <script src="public/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="public/js/deconnect.js"></script>

<!-- <?php require_once 'views/layouts/footer.php' ?> -->