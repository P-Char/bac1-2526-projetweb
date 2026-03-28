<?php
echo 'GET';
var_dump($_GET);

echo '<br>POST';
var_dump($_POST);

// echo '<br>SESSION';
// var_dump($_SESSION);


require_once "fonction.php";

$body = <<<EOT
<h1>Accueil</h1>
<p>MASKED!</p>
EOT;

creation_page("Accueil", $body);
?>
