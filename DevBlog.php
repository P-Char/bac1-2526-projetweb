<?php
require_once "fonction.php";

$body = <<<EOT
<h1>DevBlog</h1>
<h2>Meet the team behind Masked!</h2>

<div>
    <div>
        <img src="images/Matt.jpeg" width="150" alt="Matt">
        <p>Le chef de projet</p>
    </div>

    <div>
        <img src="images/Char.jpeg" width="150" alt="Char">
        <p>Un gros</p>
    </div>

    <div>
        <img src="images/Jason.jpeg" width="150" alt="Jason">
        <p>Un autre gros</p>
    </div>

    <div>
        <img src="images/Adel.jpeg" width="150" alt="Adel">
        <p>Un Arabe</p>
    </div>
</div>
EOT;

creation_page("DevBlog", $body);
?>