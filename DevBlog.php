<?php
require_once "fonction.php";

$body = <<<EOT
<h1>DevBlog</h1>
<p>Bienvenue sur la page du Dev Blog!</p>
EOT;

creation_page("DevBlog", $body);
?>