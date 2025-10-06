<?php
require 'views/layouts/headerparam.php';

// Les variables GET (par exemple pour filtrer)
$type = isset($_GET['type']) ? html_entity_decode($_GET['type']) : '';
$lieu = isset($_GET['lieu']) ? html_entity_decode($_GET['lieu']) : '';
$region = isset($_GET['region']) ? html_entity_decode($_GET['region']) : '';
$idEtablissement = isset($_GET['id']) ? intval($_GET['id']) : 0;
?>
