<?php

/**
 * =========================
 * FORMULAIRE UPLOAD
 * =========================
 */
function formSpeedrun($_page) {
    return <<<EOT
    <div class="form-container">
        <h3>Partager un nouveau SpeedRun</h3>

        <form method="POST" action="{$_page}" enctype="multipart/form-data">
            
            <label>Titre de la vidéo :</label><br>
            <input type="text" name="titre" required><br>
            
            <label>Fichier Vidéo :</label><br>
            <input type="file" name="video" accept="video/*" required><br>
            
            <input type="hidden" name="actionPOST" value="envoyerSpeedrun">

            <button type="submit">Publier</button>
        </form>
    </div>
EOT;
}


/**
 * =========================
 * UPLOAD VIDEO
 * =========================
 */
function uploadSpeedrun($_file, $_titre) {

    $retour = ['state' => true, 'message' => ''];
    $dossier = 'vidéos speedrun/';

    $taille_max = 100 * 1024 * 1024; // 100 MO

    // Vérifie taille
    if ($_file['size'] > $taille_max) {
        return [
            'state' => false,
            'message' => '<div class="message">Fichier trop lourd</div>'
        ];
    }

    // Création dossier
    if (!is_dir($dossier)) {
        mkdir($dossier, 0777, true);
    }

    // Nettoyage nom fichier
    $nomOriginal = basename($_file['name']);
    $nomNettoye = preg_replace('/([^.a-z0-9]+)/i', '-', $nomOriginal);
    $nomFinal = uniqid() . '-' . $nomNettoye;

    // Upload
    if(move_uploaded_file($_file['tmp_name'], $dossier . $nomFinal)) {

        $handle = fopen($dossier . 'liste_videos.txt', 'a');
        fputcsv($handle, [$_titre, $nomFinal], '|');
        fclose($handle);

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    return [
        'state' => false,
        'message' => '<div class="message">Erreur upload</div>'
    ];
}



/**
 * =========================
 * AFFICHAGE DES VIDEOS
 * =========================
 */
function genererListeVideos($nomFichier, $titreSection, $estAdmin = false, $estBest = false) {

    $dossier = 'vidéos speedrun/';
    $fichierPath = $dossier . $nomFichier;

    $html = "<h2>{$titreSection}</h2>";
    $html .= "<div class='videos'>";

    if(!file_exists($fichierPath) || filesize($fichierPath) == 0) {
        $html .= "<p>Aucune vidéo disponible.</p>";
    } else {

        $handle = fopen($fichierPath, 'r');

        while (($data = fgetcsv($handle, 1000, '|')) !== FALSE) {

            if(count($data) < 2) continue;

            $titre = htmlspecialchars($data[0]);
            $nomFichierVid = $data[1];
            $chemin = $dossier . $nomFichierVid;

            $ligne = $data[0] . "|" . $data[1];

            $html .= "<div class='video-card'>";
            $html .= "<strong>{$titre}</strong>";

            $html .= "
                <video controls>
                    <source src='{$chemin}'>
                </video>
            ";

            // =========================
            // BOUTONS ADMIN
            // =========================
            if ($estAdmin) {

                $html .= "<form method='POST'>";
                $html .= "<input type='hidden' name='ligne_video' value=\"{$ligne}\">";

                if (!$estBest) {
                    $html .= "<button name='actionPOST' value='promouvoir'>Mettre en meilleur temps</button>";
                }

                if ($estBest) {
                    $html .= "<button name='actionPOST' value='retirer'>Retirer</button>";
                }

                $html .= "</form>";
            }

            $html .= "</div>";
        }

        fclose($handle);
    }

    $html .= "</div>";

    return $html;
}


/**
 * Ajouter une vidéo dans les meilleurs temps
 */
function ajouterMeilleurTemps($ligneVideo) {

    $source = 'vidéos speedrun/liste_videos.txt';
    $destination = 'vidéos speedrun/meilleurs_temps.txt';

    if (!file_exists($source)) {
        return "Erreur : fichier source introuvable.";
    }

    // Ajouter la ligne dans meilleurs temps
    file_put_contents($destination, $ligneVideo . PHP_EOL, FILE_APPEND);

    return "Vidéo ajoutée aux meilleurs temps.";
}




/**
 * Retirer une vidéo des meilleurs temps
 */
function retirerMeilleurTemps($ligneVideo) {

    $fichier = 'vidéos speedrun/meilleurs_temps.txt';

    // Si fichier inexistant
    if (!file_exists($fichier)) {
        return "Fichier des meilleurs temps introuvable.";
    }

    // Lire toutes les lignes
    $lignes = file($fichier, FILE_IGNORE_NEW_LINES);

    // Supprimer la ligne correspondante
    $lignes = array_filter($lignes, function($ligne) use ($ligneVideo) {
        return $ligne !== $ligneVideo;
    });

    // Réécrire le fichier sans la vidéo supprimée
    file_put_contents($fichier, implode(PHP_EOL, $lignes));

    return "Vidéo retirée des meilleurs temps.";
}