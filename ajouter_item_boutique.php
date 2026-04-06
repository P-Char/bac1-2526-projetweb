<?php

require_once('connectdb.php');
require_once('fonction.php');
session_start();

$_SESSION['ajouter_item'] = true;

$list = [
        ["vetement", "t-shirt", "description", 45, "images/TshirtEau.png", 10],
        ["vetement", "t-shirt", "description", 45, "images/TshirtAir.png", 10],
        ["vetement", "t-shirt", "description", 45, "images/TshirtFire.png", 10],
        ["vetement", "t-shirt", "description", 45, "images/TshirtForet.png", 10],
        ["vetement", "Combo t-shirts", "description", 125, "images/ComboTshirt.png", 10],
        ["vetement", "Pull", "description", 65, "images/Pull.png", 10],
        ["objet", "Manette Xbox", "description", 69, "images/manetteXbox.png", 10],
        ["objet", "MAnette PlayStation 5", "description", 69, "images/manettePlay.png", 10],
        ["objet", "Mug", "description", 25, "images/Mug.png", 25 ],
        ["objet", "Sticker", "Description", 2, "images/Sticker.png", 205]
        ];


foreach($list as $article)
{
    ajouter_article($article,$dbh);
}

header("Location: Boutique.php");
exit;