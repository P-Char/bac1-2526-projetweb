<?php
// fonctionsSpeed.php

// Fonction pour le formulaire
function formSpeedrun($_page) {
    return <<<EOT
    <div style="background:#eee; padding:20px; border-radius:10px; margin-bottom:20px; border: 1px solid #ccc;">
        <form method="POST" action="{$_page}" enctype="multipart/form-data">
            <label style="font-weight:bold;">Titre du SpeedRun :</label><br>
            <input type="text" name="titre" required style="width:100%; margin-bottom:10px; padding:5px;"><br>
            
            <label style="font-weight:bold;">Fichier Vidéo :</label><br>
            <input type="file" name="video" accept="video/*" required><br><br>
            
            <input type="hidden" name="actionPOST" value="envoyerSpeedrun">
            <input type="submit" value="Enregistrer la vidéo" style="padding:10px 20px; cursor:pointer; background:#28a745; color:white; border:none; border-radius:5px;">
        </form>
    </div>
EOT;
}

// Fonction d'upload (utilise le dossier vu sur ta capture d'écran)
function uploadSpeedrun($_file, $_titre) {
    $retour = array('state' => true, 'message' => '');
    $dossier = 'vidéos speedrun/'; //

    if (!is_dir($dossier)) {
        mkdir($dossier, 0777, true);
    }

    $nomFichierOriginal = basename($_file['name']);
    $extension = strtolower(strrchr($nomFichierOriginal, '.'));
    
    // Nettoyage du nom (logique similaire à ton code examen)
    $nomNettoye = preg_replace('/([^.a-z0-9]+)/i', '-', $nomFichierOriginal);
    $nomFinal = uniqid() . '-' . $nomNettoye;

    if(move_uploaded_file($_file['tmp_name'], $dossier . $nomFinal)) {
        $handle = fopen($dossier . 'liste_videos.txt', 'a');
        fputcsv($handle, array($_titre, $nomFinal), '|');
        fclose($handle);
        $retour['message'] = '<span style="color:green;">Vidéo publiée avec succès !</span>';
    } else {
        $retour['state'] = false;
        $retour['message'] = '<span style="color:red;">Erreur lors du transfert.</span>';
    }
    return $retour;
}

// Fonction d'affichage
function afficherVideos() {
    $dossier = 'vidéos speedrun/';
    $fichierIndex = $dossier . 'liste_videos.txt';
    $html = "<h3>Derniers SpeedRuns</h3><div style='display:flex; flex-wrap:wrap; gap:15px;'>";

    if(!file_exists($fichierIndex)) return "<p>Aucune vidéo enregistrée.</p>";

    $handle = fopen($fichierIndex, 'r');
    while (($data = fgetcsv($handle, 1000, '|')) !== FALSE) {
        $titre = htmlspecialchars($data[0]);
        $nomFichier = $data[1];
        $chemin = $dossier . $nomFichier;

        $html .= <<<EOT
        <div style="border:1px solid #ddd; padding:10px; border-radius:5px; background: #fff; width:320px;">
            <strong style="display:block; margin-bottom:5px;">{$titre}</strong>
            <video width="300" controls>
                <source src="{$chemin}">
            </video>
        </div>
EOT;
    }
    fclose($handle);
    $html .= "</div>";
    return $html;
}

// Ta fonction de mise en page
function creation_page($titre, $body) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>{$titre}</title></head><body style='font-family:sans-serif; padding:20px;'>{$body}</body></html>";
}
?>