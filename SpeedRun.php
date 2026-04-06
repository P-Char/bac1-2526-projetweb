<?php
require_once "fonctionsSpeed.php"; 

$pageEnCours = $_SERVER['PHP_SELF'];
$messagesUpload = "";

// 1. Traitement de l'envoi
if(isset($_POST['actionPOST']) && $_POST['actionPOST'] === 'envoyerSpeedrun') {
    if(!empty($_POST['titre']) && isset($_FILES['video'])) {
        $resultat = uploadSpeedrun($_FILES['video'], $_POST['titre']);
        $messagesUpload = "<div style='margin-bottom:20px;'>" . $resultat['message'] . "</div>";
    }
}

// 2. Préparation du contenu
$body = "<link rel='stylesheet' href='css/SpeedRun.css'>"; // 👈 AJOUT ICI
$body .= "<h1>Espace SpeedRun</h1>";
$body .= $messagesUpload;
$body .= formSpeedrun($pageEnCours);
$body .= "<hr>";
$body .= afficherVideos();

// 3. Affichage
creation_page("SpeedRun", $body);
?>