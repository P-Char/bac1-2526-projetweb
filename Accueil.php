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
        <a href="#" class="btn-primary" onclick="return false;">Commencer à jouer</a>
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

$sTrailer = <<<EOT
<div class="trailer-section">
    <h2>Trailer officiel</h2>
    <div class="trailer-container">
        <video controls>
            <source src="video_trailer/trailer_HollowKnight.mp4" type="video/mp4">
        </video>
        </iframe>
    </div>
</div>
EOT;

$sPlatforme = <<<EOT
<div class="platforme-section">
    <h2>Nos platformes</h2>
        <a href="#" class="btn-platforme" onclick="return false;">Steam</a>
        <a href="#" class="btn-platforme" onclick="return false;">Nintendo Switch</a>
        <a href="#" class="btn-platforme" onclick="return false;">PlayStation 5</a>
        <a href="#" class="btn-platforme" onclick="return false;">Xbox One</a>
        <a href="#" class="btn-platforme" onclick="return false;">Epic Games</a>
</div>
EOT;

$sContact = <<<EOT
<div class="contact-section">
    <h2>Contact</h2>
        <a href="#" class="btn-contact" onclick="return false;">Instagram</a>    
        <a href="#" class="btn-contact" onclick="return false;">X</a>    
        <a href="#" class="btn-contact" onclick="return false;">Youtube</a>    
        <a href="#" class="btn-contact" onclick="return false;">Facebook</a>
</div>
EOT;

$body .= $sTitre . $sInscription .$sTrailer . $sPlatforme . $sContact;

creation_page("Accueil", $body, '<link rel="stylesheet" href="css/accueil.css">');
?>
