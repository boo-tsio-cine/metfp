<?php

require_once 'models/Model.php';

class Search extends Model
{
    public function searchKeyword($search)
    {
        // Liste des tables avec leurs colonnes uniformisées
        $sql = "
            SELECT 
                'capacitedaccueil' AS source,
                id_capacite AS id,
                nom_salle AS description,
                utilisation_salle AS type,
                effectif_salle AS detail,
                id_region,
                id_etablissement,
                'capacitedaccueil/details' AS detail_url
            FROM capacitedaccueil
            WHERE 
                nom_salle LIKE :search OR 
                utilisation_salle LIKE :search OR
                effectif_salle LIKE :search
            
            UNION ALL
            
            SELECT 
                'activite' AS source,
                id_activite AS id,
                activite AS description,
                type_activite AS type,
                sous_activite AS description,
                id_region,
                id_etablissement,
                'activite/details' AS detail_url
            FROM activite
            WHERE 
                activite LIKE :search OR 
                type_activite LIKE :search OR 
                sous_activite LIKE :search

            UNION ALL

            SELECT 
                'etablissement' AS source,
                id_etablissement AS id,
                lieu_etablissement AS description,
                type_etablissement AS description,
                NULL AS detail,
                id_region,
                NULL AS id_etablissement,
                'etablissement/details' AS detail_url
            FROM etablissement
            WHERE 
                lieu_etablissement LIKE :search OR 
                type_etablissement LIKE :search

            UNION ALL

            SELECT 
                'formateur' AS source,
                id_formateur AS id,
                CONCAT(nom_formateur, ' ', prenom_formateur) AS description,
                specialite AS type,
                genre AS detail,
                id_region,
                id_etablissement,
                'formateur/details' AS detail_url
            FROM formateur
            WHERE 
                nom_formateur LIKE :search OR 
                prenom_formateur LIKE :search OR 
                specialite LIKE :search OR 
                matiere LIKE :search

            UNION ALL

            SELECT 
                'formation' AS source,
                id_formation AS id,
                type_formation AS description,
                metier AS type,
                prevision_effectif AS detail,
                id_region,
                id_etablissement,
                'formation/details' AS detail_url
            FROM formation
            WHERE 
                metier LIKE :search OR 
                type_formation LIKE :search OR 
                prevision_effectif LIKE :search

            UNION ALL

            SELECT 
                'materiels' AS source,
                id_materiel AS id,
                designation_materiel AS description,
                type_materiel AS type,
                etat_materiel AS detail,
                id_region,
                id_etablissement,
                'materiels/details' AS detail_url
            FROM materiels
            WHERE 
                designation_materiel LIKE :search OR 
                type_materiel LIKE :search OR 
                etat_materiel LIKE :search

            UNION ALL

            SELECT 
                'metierporteur' AS source,
                id_metierporteur AS id,
                nouveaumetier AS description,
                typeformation1 AS type,
                motif AS detail,
                id_region,
                id_etablissement,
                'metierporteur/details' AS detail_url
            FROM metierporteur
            WHERE 
                nouveaumetier LIKE :search OR 
                typeformation1 LIKE :search OR 
                motif LIKE :search

            UNION ALL

            SELECT 
                'obstacles' AS source,
                id_obstacle AS id,
                probleme AS description,
                solution AS type,
                NULL AS detail,
                id_region,
                id_etablissement,
                'obstacles/details' AS detail_url
            FROM obstacles
            WHERE 
                probleme LIKE :search OR 
                solution LIKE :search

            UNION ALL

            SELECT 
                'partenaire' AS source,
                id_partenaire AS id,
                nom_partenaire AS description,
                intitule_partenaire AS type,
                objectif_partenaire AS detail,
                id_region,
                id_etablissement,
                'partenaire/details' AS detail_url
            FROM partenaire
            WHERE 
                nom_partenaire LIKE :search OR 
                intitule_partenaire LIKE :search OR 
                objectif_partenaire LIKE :search

            UNION ALL

            SELECT 
                'region' AS source,
                id_region AS id,
                nom_region AS description,
                NULL AS type,
                NULL AS detail,
                id_region,
                NULL AS id_etablissement,
                'region/details' AS detail_url
            FROM region
            WHERE 
                nom_region LIKE :search
        ";

        // Préparation et exécution de la requête
        $stmt = $this->Db->prepare($sql);
        $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetailById($source, $id)
    {
        // Liste des tables avec leurs clés primaires correctes
        $columns = [
            'capacitedaccueil' => ['id' => 'id_capacite', 'fields' => 'id_capacite, nom_salle AS nom, utilisation_salle AS utilisation, effectif_salle AS effectif_salle, etat AS etat, hauteur_salle AS hauteur, longueur_salle AS longueur, largeur_salle AS largeur '],

            'activite' => ['id' => 'id_activite', 'fields' => 'id_activite, activite AS activite, type_activite AS description, sous_activite AS description, produit AS description, compte AS description, libelle_pcop AS description, montant AS description, realise AS description, encours AS description'],

            'etablissement' => ['id' => 'id_etablissement', 'fields' => 'id_etablissement, lieu_etablissement AS lieu, type_etablissement AS type'],

            'formateur' => ['id' => 'id_formateur', 'fields' => 'id_formateur, CONCAT(nom_formateur, " ", prenom_formateur) AS nom, specialite AS specialite, genre AS genre, im AS im, diplome AS diplome, matiere AS matiere , telma AS telma, airtel AS airtel, orange AS orange , volumehoraire AS volhor'],

            'formation' => ['id' => 'id_formation', 'fields' => 'id_formation, type_formation AS type_formation, metier AS metier, prevision_effectif AS effectif, realisation_homme AS realisation_homme , realisation_femme AS realisation_femme, date_fin AS date_fin,date_debut AS date_debut, partenaire AS partenaire'],

            'materiels' => ['id' => 'id_materiel', 'fields' => 'id_materiel, designation_materiel AS designation, type_materiel AS type, etat_materiel AS etat , specification_technique_materiel AS specification, unite_materiel AS unite, quantite_materiel AS quantite, observation_materiel AS observation'],

            'metierporteur' => ['id' => 'id_metierporteur', 'fields' => 'id_metierporteur, nouveaumetier AS nouveau, typeformation1 AS type1, typeformation2 AS type2, motif AS motif, prevision AS prevision , infrastructure AS infrastructure , agrement AS agrement , formateur AS formateur , materiel AS materiel'],
          

            'obstacles' => ['id' => 'id_obstacle', 'fields' => 'id_obstacle, probleme AS probleme, solution AS solution'],

            'partenaire' => ['id' => 'id_partenaire', 'fields' => 'id_partenaire, nom_partenaire AS nom, intitule_partenaire AS intitule, objectif_partenaire AS objectif, duree_partenaire AS duree , debut_partenaire AS debut, fin_partenaire AS fin, app AS app, realisation AS realisation, actencours AS actencours, prevision AS prevision '],

            'region' => ['id' => 'id_region', 'fields' => 'id_region, nom_region AS nom']
        ];
    
        // Vérifie si la table demandée existe bien
        if (!isset($columns[$source])) {
            return false;
        }
    
        // Sélection des colonnes et de la clé primaire de la table
        $id_column = $columns[$source]['id'];
        $fields = $columns[$source]['fields'];
    
        // Construction et exécution de la requête SQL
        $sql = "SELECT $fields FROM $source WHERE $id_column = :id LIMIT 1";
    
        $stmt = $this->Db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    

}
