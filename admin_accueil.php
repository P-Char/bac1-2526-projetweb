<?php
require_once "fonction.php";
require_once "connectdb.php";

session_start();
//debug();
$body = "";
if(!isset($_SESSION['acces']) || $_SESSION['acces'] != 2){
   $body .= 'ACCES REFUSE' ;
}
else{

    $message = "";

    //Sauvegarde
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        foreach ($_POST as $cle => $contenu){
            $sQuery = 'UPDATE editor_page SET contenu = ? WHERE cle = ?';
            $stmt=$dbh->prepare($sQuery);
            $stmt->execute([$contenu, $cle]);
        }
        $message = "<p style='color:green;'>Modification enregistrées</p>";
    }
    // 1 On charge le contenu depuis la base de db
    $sHeroTitre = getContenuAccueil("hero_titre", $dbh);
    $sHeroSousTitre = getContenuAccueil("hero_soustitre", $dbh);
    $sInscription_Titre = getContenuAccueil("inscription_titre", $dbh);
    $sInscription_SousTitre = getContenuAccueil("inscription_soustitre", $dbh);
    $sTrailer_Titre = getContenuAccueil("trailer_titre", $dbh);
    $sPlateforme_Titre = getContenuAccueil("plateforme_titre", $dbh);
    $sContact_Titre = getContenuAccueil("contact_titre", $dbh);

    // Construction du body
    $body = <<<EOT
    <h1>Administration de la page d'accueil</h1>
    $message
    
    <form method="POST">

        <h3>Titre Hero</h3>
        <textarea name="hero_titre">$sHeroTitre</textarea>

        <h3>Sous-Titre Hero</h3>
        <textarea name="hero_soustitre">$sHeroSousTitre</textarea>

        <h3>Titre Inscription</h3>
        <textarea name="inscription_titre">$sInscription_Titre</textarea>

        <h3>Sous-Titre Hero</h3>
        <textarea name="inscription_soustitre">$sInscription_SousTitre</textarea>

        <h3>Titre Trailer</h3>
        <textarea name="trailer_titre">$sTrailer_Titre</textarea>

        <h3>Titre Plateformes</h3>
        <textarea name="plateforme_titre">$sPlateforme_Titre</textarea>

        <h3>Titre Contacts</h3>
        <textarea name="contact_titre">$sContact_Titre</textarea>

        <br><br>
        <button type="submit">Enregistrer</button>
    </form>

    <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('hero_titre');
        CKEDITOR.replace('hero_soustitre');
        CKEDITOR.replace('inscription_titre');
        CKEDITOR.replace('inscription_soustitre');
        CKEDITOR.replace('trailer_titre');
        CKEDITOR.replace('plateforme_titre');
        CKEDITOR.replace('contact_titre');
    </script>
    EOT;

}


creation_page("Page d'administration", $body, '<link rel="stylesheet" href="css/accueil.css">');
?>
