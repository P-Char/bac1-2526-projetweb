<?php
require_once "fonction.php";
require_once "connectdb.php";
session_start();

debug();
$body = <<<EOT
<h1>Accueil</h1>
<p>MASKED!</p>
EOT;

creation_page("Accueil", $body);
?>
