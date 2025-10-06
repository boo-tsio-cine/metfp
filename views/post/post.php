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
$titre = "Blog | List des post";
require_once 'views/layouts/header.php';
require_once 'controllers/PostController.php';
// var_dump($posts);


 ?>


<div class="container bg-secondary mt-5 p-4">

    <h1 class="text-white">List post</h1>
    <div class="btn-group">
        <button type="button" class="btn btn-primary">Tous</button>
        <button type="button" class="btn btn-primary">Sport</button>
        <button type="button" class="btn btn-primary">Cuisine</button>
        <button type="button" class="btn btn-primary">Programmation</button>
    </div>



    <div class="posts mt-3">
    <?php foreach($posts as $post) :?>
        <div class="item">
            <h6 class="text-dark"><?=$post['createdAt']?></h6>
            <h2><?=$post['titre']?></h2>
            <span class="category mb-3">
            <?=$post['category']?>
            </span> <br>
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <a href="?url=detail&id=<?= $post['id']?>" class="btn btn-warning">View</a>
                <form action="" method="POST">
                    <input type="hidden" name="id" value="<?= $post['id']?>">
                    <button type="submit" name="btn-delete" class="btn btn-danger">Delete</button>
                    <a href="?url=update&id=<?= $post['id']?>" class="btn btn-success mt-2">Update</a>

                </form>
            </div>
        </div>
    <?php endforeach ?>
        
    </div>

</div>



<?php require_once 'views/layouts/footer.php' ?>