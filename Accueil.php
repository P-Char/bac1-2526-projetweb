<?php
require_once "fonction.php";
require_once "connectdb.php";

session_start();

//debug();  
$body = <<<EOT

EOT;

 $formulaire1 = <<<EOT
<div class="hero-buttons">
    <a class="btn-primary">Commencer à jouer</a>
    <a href="Lore.php" class="btn-secondary">Découvrir l'histoire</a>
</div>
EOT;

$sTitre = <<<EOT
<div class="hero">
    <h1>MASKED INTERACTIVE!</h1>
    <h2>Embarquez dans une aventure platformer 2D épique</h2>

    $formulaire1
</div>
EOT;

$sSousPartie = <<<EOT
<h2>Prêt pour l'aventure ?</h2>
<h3>Rejoignez des milliers de joueurs dans un monde de pixels</h3>
<form method="GET">
    <input type="submit" formaction="Inscription.php" value="Créer un compte gratuitement"/>
</form>
EOT;

$sPlatforme = <<<EOT
<h2>Nos platformes</h2>
<form method="GET">
    <input type="submit" value="Steam"/>
    <input type="submit" value="Nintendo Switch"/>
    <input type="submit" value="PlayStation 5"/>
    <input type="submit" value="XboX One"/>
    <input type="submit" value="Epic Games"/>
</form>
EOT;

$sContact = <<<EOT
<h2>Contact</h2>
<form method="GET">
    <input type="submit" value="Instagram"/>
    <input type="submit" value="X"/>
    <input type="submit" value="Youtube"/>
    <input type="submit" value="Facebook"/>
</form>
EOT;

$body .= $sTitre . $sSousPartie . $sPlatforme . $sContact;

creation_page("Accueil", $body, '<link rel="stylesheet" href="css/accueil.css">');
?>
