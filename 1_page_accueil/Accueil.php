<?php
require_once "../7_fichier_fonction/fonction.php";
require_once "../0_connection_db/connectdb.php";

session_start();

// Vérifie si l'utilisateur veut se déconnecter et redirige vers l'accueil
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: Accueil.php");
    exit;
}

//debug();  
$body = "";

$sHeroTitre = getContenuAccueil("hero_titre", $dbh);
$sHeroSousTitre = getContenuAccueil("hero_soustitre", $dbh);

$sTitre = <<<EOT
<div class="hero">
    <h1>$sHeroTitre</h1>
    <h2>$sHeroSousTitre</h2>

    <div class="hero-buttons">
        <a href="#" class="btn-primary" onclick="return false;">Commencer à jouer</a>
        <a href="../4_page_lore/Lore.php" class="btn-secondary">Découvrir l'histoire</a>
    </div>
</div>
EOT;

$iPegi = <<<EOT
<div class="pegi-badge">
    <img src="image_accueil/PEGI3.png" alt="PEGI 3">
</div>
EOT;

$sInscription_Titre = getContenuAccueil("inscription_titre", $dbh);
$sInscription_SousTitre = getContenuAccueil("inscription_soustitre", $dbh);

$sInscription = <<<EOT
<div class="inscription-section">
    <h1>$sInscription_Titre</h1>
    <h2>$sInscription_SousTitre</h2>
    <div class="inscription-section-buttons">
        <a href="../6_connexion/inscription.php" class="btn-inscription">S'inscrire</a>
    </div>
</div>
EOT;

$sTrailer_Titre = getContenuAccueil("trailer_titre", $dbh);

$sTrailer = <<<EOT
<div class="trailer-section">
    <h2>$sTrailer_Titre</h2>
    <div class="trailer-container">
        <video controls>
            <source src="video_trailer/trailer_HollowKnight.mp4" type="video/mp4">
        </video>
    </div>
</div>
EOT;

$sPlateforme_Titre = getContenuAccueil("plateforme_titre", $dbh);

$sPlatforme = <<<EOT
<div class="platforme-section">
    <h2>$sPlateforme_Titre</h2>
    <a href="#" class="btn-platforme" onclick="return false;">Steam</a>
    <a href="#" class="btn-platforme" onclick="return false;">Nintendo Switch</a>
    <a href="#" class="btn-platforme" onclick="return false;">PlayStation 5</a>
    <a href="#" class="btn-platforme" onclick="return false;">Xbox One</a>
    <a href="#" class="btn-platforme" onclick="return false;">Epic Games</a>
</div>
EOT;

$sContact_Titre = getContenuAccueil("contact_titre", $dbh);

$sContact = <<<EOT
<div class="contact-section">
    <h2>$sContact_Titre</h2>
    <a href="#" class="btn-contact" onclick="return false;">Instagram</a>    
    <a href="#" class="btn-contact" onclick="return false;">X</a>    
    <a href="#" class="btn-contact" onclick="return false;">Youtube</a>    
    <a href="#" class="btn-contact" onclick="return false;">Facebook</a>
</div>
EOT;

$body.=$sTitre.$iPegi.$sInscription.$sTrailer.$sPlatforme.$sContact;

creation_page("Accueil", $body, '<link rel="stylesheet" href="../css/accueil.css">');
?>
