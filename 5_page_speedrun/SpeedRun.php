<?php 
// =========================
// IMPORT DES FICHIERS
// =========================
require_once "../7_fichier_fonction/fonction.php";
require_once "../7_fichier_fonction/fonctionsSpeed.php";

session_start();


// =========================
// VARIABLES DE SESSION
// =========================
$pageEnCours = $_SERVER['PHP_SELF'];
$messagesUpload = "";

// UTILISATEUR CONNECTÉ
$estConnecte = !empty($_SESSION['username']);

// ADMIN (acces = 2)
$estAdmin = $estConnecte && isset($_SESSION['acces']) && (int)$_SESSION['acces'] === 2;


// =========================
// 1. UPLOAD VIDEO
// =========================
if ($estConnecte && isset($_POST['actionPOST']) && $_POST['actionPOST'] === 'envoyerSpeedrun') {
    
    if (!empty($_POST['titre']) && isset($_FILES['video'])) {
        $resultat = uploadSpeedrun($_FILES['video'], $_POST['titre']);
        $messagesUpload = $resultat['message'];
    }
}


// =========================
// 2. ACTIONS ADMIN
// =========================
if ($estAdmin && isset($_POST['actionPOST'])) {

    // Ajouter en meilleur temps
    if ($_POST['actionPOST'] === 'promouvoir' && !empty($_POST['ligne_video'])) {
        $messagesUpload = ajouterMeilleurTemps($_POST['ligne_video']);
    }

    // Retirer des meilleurs temps
    if ($_POST['actionPOST'] === 'retirer' && !empty($_POST['ligne_video'])) {
        $messagesUpload = retirerMeilleurTemps($_POST['ligne_video']);
    }
}


// =========================
// 3. CONSTRUCTION PAGE
// =========================
$body  = '<h1>Espace SpeedRun</h1>';
$body .= '<p>Bienvenue ! Ici, vous pouvez uploader vos speedrun et admirer ceux des autres.</p>';

// Message retour
$body .= $messagesUpload;


// =========================
// FORMULAIRE
// =========================
if ($estConnecte) {
    $body .= formSpeedrun($pageEnCours);
} else {
    $body .= '<p class="message">
                <a href="../6_connexion/Login.php">Connectez-vous</a> pour uploader un speedrun.
              </p>';
}


// =========================
// LISTES DES VIDEOS
// =========================

// Toutes les vidéos (VISIBLE UNIQUEMENT PAR LES ADMINS)
if ($estAdmin) {
    $body .= genererListeVideos(
        'liste_videos.txt',
        "Derniers speedruns",
        $estAdmin
    );
}

// Meilleurs temps (VISIBLE PAR TOUT LE MONDE)
$body .= genererListeVideos(
    'meilleurs_temps.txt',
    "Meilleurs Temps",
    $estAdmin,
    true
);


// =========================
// AFFICHAGE FINAL
// =========================
creation_page("SpeedRun", $body, '<link rel="stylesheet" href="../css/SpeedRun.css">');

?>