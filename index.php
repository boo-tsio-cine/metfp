<?php

// include_once ('classes/User.php');
// include_once ('classes/Account.php');
// include_once ('classes/Agent.php');
// include_once ('format.php');


// $jack_u = new User('Jack','ITH 452 12');
// $doe_u = new User('Doe','VB 65 Isotry 5');


// // INJECTION DE DEPENDANCE.
// $jack_c = new Account($jack_u,'15000',25);
// $doe_c = new Account($doe_u,'15000',250);
// $jack_c -> depot(600);
// $jack_c -> retrait(50);
// $jack_c -> voir_solde();
// $jack_c -> transfer($doe_c,75);


// // dump($jack_u);
// dump($jack_c);
// dump($doe_c);

// $jimmy_a = new Agent('Jimmy','ITM','Secretaire');
// dump($jimmy_a);
// $jimmy_a->detail();


?>


<?php 

require_once 'routes/Router.php';
require_once 'database/Database.php';

$db = new Database();
$db->getDb();

$router = new Router();
$router->start();
