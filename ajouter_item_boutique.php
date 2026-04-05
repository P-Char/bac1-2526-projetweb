<?php

require_once('connectdb.php');
require_once('fonction.php');
session_start();
?>

<form method="GET" action="">

<?php
$list = [
        ["vetement", "t-shirt", "description", 45, "images/Jason.jpeg", 10],
        ["vetement", "t-shirt", "description", 45, "images/Matt.jpeg", 10],
        ["vetement", "t-shirt", "description", 45, "images/Adel.jpeg", 10],
        ["objet", "Mug", "description", 25, "images/Mug.png", 25 ]
        ];


foreach($list as $article)
{
    ajouter_article($article,$dbh);
}