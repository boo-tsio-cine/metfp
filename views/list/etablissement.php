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
$titre = "Liste des établissements ";
require_once 'views/layouts/header.php';


 ?>

 <div class="list">
  
    <div class="list-etablissement-lien">
        <a href="?url=insereretablissement" class="list-etablissement-lien-insert">Insertion</a>
 
    </div>

    <h1 class="list-etablissement-title">Liste des établissement</h1>

   



    <section class="list-etablissement-section " >
  
        
        <table class="list-etablissement-section-table">
            <thead class="list-etablissement-section-table-thead">
                    <tr class="list-etablissement-section-table-thead-tr">
                        <th class="list-etablissement-section-table-thead-tr-th-region">Région</th>    
                        <th class="list-etablissement-section-table-thead-tr-th-type">Type</th>    
                        <!-- <th class="list-etablissement-section-table-thead-tr-th-type">essai</th>     -->
                        <th class="list-etablissement-section-table-thead-tr-th-lieu">Lieu</th>    
                        <th class="list-etablissement-section-table-thead-tr-th-param">Paramètre</th>    
                    </tr>
                    
            </thead>
            <?php foreach($etablissement as $etablissements) : ?>
            <tbody class="list-etablissement-section-table-tbody">
                <td class="list-etablissement-section-table-tbody-td">
                    <a href="?url=regiondetail&id=<?= $etablissements['id_region'] ?>" class="list-etablissement-table-tbody-td-lieu">
                        <?= $etablissements['nom_region'] ?>
                    </a>
                </td>

                <td class="list-etablissement-section-table-tbody-td-type">
               
                    <?= $etablissements['type_etablissement'] ?>
                  
                
                </td>

                <!-- <td class="list-etablissement-section-table-tbody-td-type">
                <a href="?url=typeetablissement&type=<?= $etablissements['type_etablissement']?>" class="list-etablissement-table-tbody-td-lieu" style="">
               
               <?= $etablissements['type_etablissement'] ?>
               </a> -->
             
           
                </td>
                
                <td class="list-etablissement-section-table-tbody-td">
                    <a href="?url=detail&id=<?= $etablissements['id_etablissement']?>" class="list-etablissement-table-tbody-td-lieu" style="">
                    <?= $etablissements['lieu_etablissement'] ?>
                    </a>

                    
                </td>
                <td class="list-etablissement-section-table-tbody-td-form">
                        
                    <a href="?url=listcapacite&id=<?= $etablissements['id_etablissement']?>" class="" style=""><i class="fas fa-edit"></i></a>
                </td>
            </tbody>
            <?php endforeach ?>
        
        </table>
 
    </section>
</div>

 <!-- Ajouter ces balises avant la fermeture de la balise </body> -->
 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

<script src="path/to/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>


<script src="public/fontawesome/js/all.css"></script>
    <script src="public/fontawesome/js/all.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.min.css"></script>
    <script src="public/fontawesome/js/fontawesome.css"></script>
    <script src="public/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="public/js/deconnect.js"></script>
</body>

<!-- <?php require_once 'views/layouts/footer.php' ?> -->