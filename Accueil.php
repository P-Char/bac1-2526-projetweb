<?php
require_once "fonction.php";
require_once "connectdb.php";

session_start();

//debug();  
$body = "";

$sTitre = <<<EOT
<div class="hero">
    <h1>MASKED INTERACTIVE!</h1>
    <h2>Embarquez dans une aventure platformer 2D épique</h2>

    <div class="hero-buttons">
        <a href="#" class="btn-primary">Commencer à jouer</a>
        <a href="Lore.php" class="btn-secondary">Découvrir l'histoire</a>
    </div>

</div>
EOT;

$sInscription = <<<EOT
<div class="inscription-section">
    <h1>Prêt pour l'aventure ?</h1>
    <h2>Rejoignez des milliers de joueurs dans un monde de pixels</h2>
    <div class="inscription-section-buttons">
        <a href="inscription.php" class="btn-inscription">S'inscrire</a>
    </div>
</div>
EOT;

$sPlatforme = <<<EOT
<div class="platform-section">
    <h2>Nos platformes</h2>
    <a href="#">Steam</a>
    <a href="#">Nintendo Switch</a>
    <a href="#">PlayStation 5</a>
    <a href="#">Xbox One</a>
    <a href="#">Epic Games</a>
</div>
EOT;

$sContact = <<<EOT
<h2>Contact</h2>
    <a href="#">Instagram</a>    
    <a href="#">X</a>    
    <a href="#">Youtube</a>    
    <a href="#">Facebook</a>
EOT;

$body .= $sTitre . $sInscription . $sPlatforme . $sContact;

creation_page("Accueil", $body, '<link rel="stylesheet" href="css/accueil.css">');
?>
