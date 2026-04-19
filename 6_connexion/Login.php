<?php
require_once "../7_fichier_fonction/fonction.php";
require_once "../0_connection_db/connectdb.php";
session_start();
// debug();

$body = "";

// Si la session n'existe pas, on doit se connecter
if (!isset($_SESSION['username'])){
    $sError = '';
    // On vérifie que le formulaire est correctement rempli
    if(!empty($_POST['login']) AND !empty($_POST['Password']))
        {
            $sQuery = 'SELECT * FROM user WHERE login=:login AND Password=:Password';
            $stmt = $dbh->prepare($sQuery);
            $stmt->bindParam(':login', $_POST['login'],PDO::PARAM_STR,20);
            $stmt->bindParam(':Password', $_POST['Password'],PDO::PARAM_STR,20);

            // S'il y a des problèmes
            if(!$stmt->execute())
            {
                // DEBUG
                $sError .= "Probleme de requête";
                // FIN DEBUG
            }
            // Si aucun problème de requête
            else
            {
                // si $stmt->rowCount() = 0, le client n'existe pas
                // si c'est >1, il y a un problème d'intégrité dans la table.
                if($stmt->rowCount() == 1)
                {
                    // authentification réussie
                    $sAuthStatus = 'SUCCESS';
                    $sError = 'Authentification Réussie';
                    $_SESSION['username'] = $_POST['login'];
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    $_SESSION["acces"] = $row['Role'];
                    header('Location: ../1_page_accueil/Accueil.php');
                }
                else
                {
                    // échec de l'authentification
                    $sAuthStatus = 'FAIL';
                    $sError = 'Mauvais login ou mot de passe';
                }

                if($fichier = fopen('auth.log', 'ab'))
                {
                    // On récupère la date
                    $aDate = getdate();

                    $log = "{$aDate['mday']}/{$aDate['mon']}/{$aDate['year']} {$aDate['hours']}:{$aDate['minutes']}:{$aDate['seconds']} => ";
                    $count = fwrite($fichier,$log.$_POST['login']."=> {$sAuthStatus}\n");
                    fclose($fichier);
                }
                else
                {
                    echo 'Problème de fichier';
                }
            }
        }

        // Génère le bloc d'erreur seulement si nécessaire
        $sErrorLogin = "";
        if(!empty($sError)){
            $sErrorLogin = "<div class='error-box'>$sError</div>";
        }

        $formulaire = <<<EOT
        <div class="form-container">
            <h1>Connexion</h1>

            <form action="" method="post">
                <input type="text" name="login" placeholder="Votre login"/>

                <input type="password" name="Password" placeholder="Votre mot de passe"/>

                $sErrorLogin;
                
                <div class="checkbox-line">
                    <input type="checkbox" name="remember">
                    <label>Se souvenir de moi</label>
                </div>

                <input type="submit" name="validation" value="Identifiez-vous" />

                <button type="submit" formaction="Inscription.php"> S'inscrire </button>
            </form>
        </div> 
        EOT;   
}
else // Si la session existe, on est donc authentifié
{
    // Si il y a une demande de logout, on détruit la session
    if(isset($_GET['logout']))
    {
        session_destroy();
        header('Location: Login.php');
    }
    else // Sinon l'utilisateur est revenu manuellement sur la page, on le redirige vers la page d'acceuil
    {
        header('Location: ../1_page_accueil/Accueil.php');
    }
    $dbh = NULL;
}

$body.= $formulaire;

creation_page("Connection", $body, '<link rel="stylesheet" href="../css/connection.css">');
?>