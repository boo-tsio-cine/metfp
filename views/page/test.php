<?php
require_once 'views/layouts/head.php';
?>

<h1>Bienvenue sur la page de test</h1>
<p>Votre immatricule : <?= htmlspecialchars($_SESSION['immatricule']) ?></p>

<a href="index.php?url=logout">Se déconnecter</a>
</body>
</html>
