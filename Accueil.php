<?php
require_once "fonction.php";
require_once "connectdb.php";

session_start();

debug();
$body = "";

$sTitre = <<<EOT
<h1>MASKED INTERACTIVE!</h1>
<h2>Embarquez dans une aventure platformer 2D épique</h2>
<div class="hero"></div>
<img src="images/Page_Accueil_Site.png" alt="ImagePrincipale" width="400">
EOT;

 $formulaire1 = <<<EOT
<form method="GET">
    <input type="submit" value="Commencer à jouer" />
    <input type="submit" formaction="Lore.php" value="Découvrir l'histoire" />
</form>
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

$body .= $sTitre . $formulaire1 . $sSousPartie . $sPlatforme . $sContact;

creation_page("Accueil", $body);
?>
