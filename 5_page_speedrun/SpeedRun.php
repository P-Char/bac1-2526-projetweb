<?php
// SpeedRun.php
require_once "../7_fichier_fonction/fonction.php";

require_once "../7_fichier_fonction/fonctionsSpeed.php"; 

session_start();

//debug();


$pageEnCours = $_SERVER['PHP_SELF'];
$messagesUpload = "";

// 1. Traitement de l'envoi du formulaire
if(isset($_POST['actionPOST']) && $_POST['actionPOST'] === 'envoyerSpeedrun') {
    if(!empty($_POST['titre']) && isset($_FILES['video'])) {
        $resultat = uploadSpeedrun($_FILES['video'], $_POST['titre']);
        $messagesUpload = $resultat['message'];
    }
}

// 2. Construction du Corps de la page
$body = <<<EOT
    <h1>Espace SpeedRun</h1>"
EOT;
$body .= "<p>Bienvenue ! Ici, vous pouvez uploader vos speedrun et admirer ceux des autres.</p>";

// Zone d'affichage des messages (succès/erreur)
$body .= $messagesUpload;

// Affichage du formulaire d'ajout
$body .= formSpeedrun($pageEnCours);

// SECTION 1 : TOUTES LES VIDEOS (Automatique)
$body .= genererListeVideos('liste_videos.txt', "Dernier speedrun");

// SECTION 2 : MEILLEURS TEMPS (Ta sélection manuelle)
// Note : Pour ajouter une vidéo ici, copie une ligne de liste_videos.txt vers meilleurs_temps.txt
$body .= genererListeVideos('meilleurs_temps.txt', " Meilleurs Temps (Sélection Officielle)", "#d4af37");

// 3. Appel de la mise en page finale
creation_page("SpeedRun", $body, '<link rel="stylesheet" href="../css/SpeedRun.css">');
?>