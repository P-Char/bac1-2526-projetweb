<?php
require_once "../7_fichier_fonction/fonction.php";
require_once "../0_connection_db/connectdb.php";

session_start();
//debug();
$body = "";
if(!isset($_SESSION['acces']) || $_SESSION['acces'] != 2){
   $body.='ACCES REFUSE';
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
        $message = "<p class='message-ok'>Modification enregistrées</p>";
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
    $body=<<<EOT
    <h1>Administration de la page d'accueil</h1>
    $message
    <form method="POST">

        <h3>Titre Hero</h3>
        <textarea id="hero_titre" name="hero_titre">$sHeroTitre</textarea>

        <h3>Sous-Titre Hero</h3>
        <textarea id="hero_soustitre" name="hero_soustitre">$sHeroSousTitre</textarea>

        <h3>Titre Inscription</h3>
        <textarea id="inscription_titre" name="inscription_titre">$sInscription_Titre</textarea>

        <h3>Sous-Titre Hero</h3>
        <textarea id="inscription_soustitre" name="inscription_soustitre">$sInscription_SousTitre</textarea>

        <h3>Titre Trailer</h3>
        <textarea id="trailer_titre" name="trailer_titre">$sTrailer_Titre</textarea>

        <h3>Titre Plateformes</h3>
        <textarea id="plateforme_titre" name="plateforme_titre">$sPlateforme_Titre</textarea>

        <h3>Titre Contacts</h3>
        <textarea id="contact_titre" name="contact_titre">$sContact_Titre</textarea>

        <br><br>
        <button type="submit">Enregistrer</button>
    </form>

    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#hero_titre'));
        ClassicEditor.create(document.querySelector('#hero_soustitre'));
        ClassicEditor.create(document.querySelector('#inscription_titre'));
        ClassicEditor.create(document.querySelector('#inscription_soustitre'));
        ClassicEditor.create(document.querySelector('#trailer_titre'));
        ClassicEditor.create(document.querySelector('#plateforme_titre'));
        ClassicEditor.create(document.querySelector('#contact_titre'));
    </script>
    EOT;
}
creation_page("Page d'administration", $body, '<link rel="stylesheet" href="../css/admin_accueil.css">');
?>
