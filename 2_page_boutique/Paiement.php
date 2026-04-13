<?php
require_once "../7_fichier_fonction/fonction.php";
require_once('../7_fichier_fonction/fonction_boutique.php');
session_start();

$body = <<<hola
        <header>
            <nav class="navboutique">
                <a href="Boutique.php">
                    <h1>Boutique</h1>
                </a>
                <div class="panier">
                    <a href="panier.php">
                        <img src="images_boutique/panier.png" alt="" width="90%">
                    </a>
                </div>
            </nav>
        </header>
hola;

///////////////////////////
// VERIFICATION DE LOGIN //
///////////////////////////

$message="";
if(isset($_SESSION['username']))
{
    if(isset($_POST['submit']) && $_POST['submit'] == 'Valider')
    {
        $nom = $_POST['nom'] ?? "";
        $prenom = $_POST['prenom'] ?? "";
        $mail = $_POST['mail'] ?? "";
        $adresse = $_POST['adresse'] ?? "";
        
        if(!filter_var($mail, FILTER_VALIDATE_EMAIL)) 
        {
            $message = '<div class="message">mail invalide</div>';
            
        }

        acheteur($dbh, $nom, $prenom, $mail, $adresse);
        panier_vendu();
        
        $message = <<< hola
            <div class="message">
                Vos articles sont en route
            </div>
              
        hola;
    }

    $body .= <<<EOT
        
        <a href="Boutique.php">
            <button type="submit">Continuer à acheter</button>
        </a>
        <div class="grillepaie">
            <form method="POST" action="Paiement.php">
                Nom :<input type="text" name="nom" required><br>
                Prenom :<input type="text" name="prenom" required><br>
                Mail : <input type="email" name="mail" required><br> 
                Adresse : <input type="text" name="adresse" required><br>
                <input type="submit" name="submit" value="Valider"> 
                $message
            </form>
        </div>
    EOT;
}
else
{
    header("Location: ../6_connexion/login.php");
    exit;
}

creation_page("Paiement", $body, '<link rel="stylesheet" href="../css/paiement.css">');