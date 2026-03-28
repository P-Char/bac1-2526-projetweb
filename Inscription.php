<?php
require_once "fonction.php";

$body = <<<EOT
<h1>Page d'inscription</h1>
<p>Bienvenue nous allons créer votre compte!</p>
EOT;

creation_page("Inscription", $body);
?>