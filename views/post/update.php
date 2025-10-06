<?php
    session_start();
?>

<?php 
$titre = "Blog | Mettre à jour";
require_once 'views/layouts/header.php';
// var_dump($post);
 ?>

<div class="container bg-dark mt-5 p-4">

    <h1 class="text-white text-center ">Mettre à jours</h1>

    <form action="" class="p-2 bg-light w-50 m-auto bg-info" method="POST">
    <input type="hidden" name="id" value="<?= $post['id'] ?>">
        <div class="mb-3 mt-3">
            <label for="titre" class="form-label">Titre:</label>
            <input type="text" name="titre" value="<?=
               $post['titre']
            ?>" class="form-control" id="email" placeholder="Enter email" name="email">
        </div>
        <div class="mb-3">
            <label for="cotenue" class="form-label">Contenu:</label>
           <textarea name="contenu" placeholder="Creer votre contenu" value="<?php
              $post['content']
            ?>" id="" class="form-control"><?=
            $post['content']
          ?>    </textarea>
        </div>
        <div>
        <label for="category" class="form-label">Categorie</label>
            <select name="category"  id="category" class="form-control mb-4">
                <option value="sport" <?php if($post['category'] == 'sport') echo 'selected' ?> >Sport</option>
                <option value="cuisine" <?php if($post['category'] == 'cuisine') echo 'selected' ?>>Cuisine</option>
                <option value="technologie" <?php if($post['category'] == 'programmation') echo 'selected' ?>>Programmation</option>
            </select>
        </div>
     
        <button type="submit" class="btn btn-primary w-100" name="btn-update">Valider</button>
</form>

</div>



<?php require_once 'views/layouts/footer.php' ?>