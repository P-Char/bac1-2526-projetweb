<?php
// fonctionsSpeed.php

/**
 * Génère le formulaire d'upload
 */
function formSpeedrun($_page) {
    return <<<EOT
    <div style="background:#eee; padding:20px; border-radius:10px; margin-bottom:30px; border: 1px solid #ccc; color: #333;">
        <h3 style="margin-top:0;">Partager un nouveau SpeedRun</h3>
        <form method="POST" action="{$_page}" enctype="multipart/form-data">
            <label style="font-weight:bold;">Titre de la vidéo :</label><br>
            <input type="text" name="titre" placeholder="Ex: Record Monde Niveau 1" required style="width:100%; margin-bottom:15px; padding:8px; border-radius:4px; border:1px solid #ccc;"><br>
            
            <label style="font-weight:bold;">Fichier Vidéo (Format MP4/WebM - Max 500Mo) :</label><br>
            <input type="file" name="video" accept="video/*" required style="margin-bottom:15px;"><br>
            
            <input type="hidden" name="actionPOST" value="envoyerSpeedrun">
            <input type="submit" value="🚀 Publier mon record" style="padding:10px 20px; cursor:pointer; background:#28a745; color:white; border:none; border-radius:5px; font-weight:bold;">
        </form>
    </div>
EOT;
}

/**
 * Gère l'upload physique et l'écriture dans le fichier texte
 */
function uploadSpeedrun($_file, $_titre) {
    $retour = array('state' => true, 'message' => '');
    $dossier = 'vidéos speedrun/'; 

    // 1. Vérification de la taille (500 Mo)
    $taille_max = 500 * 1024 * 1024; 
    if ($_file['size'] > $taille_max) {
        $retour['state'] = false;
        $retour['message'] = '<div style="color:red; font-weight:bold; padding:10px; border:1px solid red;">❌ Erreur : Le fichier est trop lourd (Maximum 500 Mo).</div>';
        return $retour;
    }

    // 2. Création du dossier si inexistant
    if (!is_dir($dossier)) {
        mkdir($dossier, 0777, true);
    }

    // 3. Nettoyage du nom de fichier
    $nomOriginal = basename($_file['name']);
    $extension = strtolower(strrchr($nomOriginal, '.'));
    $nomNettoye = preg_replace('/([^.a-z0-9]+)/i', '-', $nomOriginal);
    $nomFinal = uniqid() . '-' . $nomNettoye;

    // 4. Déplacement du fichier
    if(move_uploaded_file($_file['tmp_name'], $dossier . $nomFinal)) {
        // Enregistrement de l'index dans le fichier texte
        $handle = fopen($dossier . 'liste_videos.txt', 'a');
        fputcsv($handle, array($_titre, $nomFinal), '|');
        fclose($handle);
        $retour['message'] = '<div style="color:green; font-weight:bold; padding:10px; border:1px solid green;">✅ Vidéo enregistrée avec succès !</div>';
    } else {
        $retour['state'] = false;
        $retour['message'] = '<div style="color:red; font-weight:bold; padding:10px; border:1px solid red;">❌ Erreur technique lors du transfert.</div>';
    }
    return $retour;
}

/**
 * Affiche la liste des vidéos selon le fichier source
 */
function genererListeVideos($nomFichier, $titreSection, $couleurTitre = "#333") {
    $dossier = 'vidéos speedrun/';
    $fichierPath = $dossier . $nomFichier;
    
    $html = "<h2 style='color:{$couleurTitre}; border-bottom: 2px solid {$couleurTitre}; padding-bottom:10px; margin-top:40px;'>{$titreSection}</h2>";
    $html .= "<div style='display:flex; flex-wrap:wrap; gap:20px;'>";

    if(!file_exists($fichierPath) || filesize($fichierPath) == 0) {
        $html .= "<p style='font-style:italic; color:#777;'>Aucune vidéo disponible pour le moment.</p>";
    } else {
        $handle = fopen($fichierPath, 'r');
        while (($data = fgetcsv($handle, 1000, '|')) !== FALSE) {
            if(count($data) < 2) continue;
            $titre = htmlspecialchars($data[0]);
            $nomFichierVid = $data[1];
            $chemin = $dossier . $nomFichierVid;

            $html .= <<<EOT
            <div style="border:1px solid #ddd; padding:15px; border-radius:8px; background: #fff; width:320px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <strong style="display:block; margin-bottom:10px; font-size:1.1em; height: 1.2em; overflow: hidden;">{$titre}</strong>
                <video width="100%" controls style="border-radius:4px; background:#000;">
                    <source src="{$chemin}">
                    Désolé, votre navigateur ne supporte pas la vidéo.
                </video>
            </div>
EOT;
        }
        fclose($handle);
    }
    $html .= "</div>";
    return $html;
}

/**
 * Mise en page globale avec ton CSS et Menu
 */
function creation_page($titre, $body) {
    echo <<<EOT
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{$titre}</title>
    <link href="css/SpeedRun.css" rel="stylesheet" type="text/css">
</head>
<body>
    <nav>
        <ul id="nav">
            <li><a href="Accueil.php">Accueil</a></li>
            <li><a href="SpeedRun.php" class="active">SpeedRun</a></li>
            <li><a href="Boutique.php">Boutique</a></li>
        </ul>
    </nav>
    <hr>
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 20px;">
        {$body}
    </div>
    <footer style="text-align:center; margin-top:50px; padding:20px; color:#888; font-size:0.8em;">
        &copy; 2026 - Projet SpeedRun G9
    </footer>
</body>
</html>
EOT;
}
?>