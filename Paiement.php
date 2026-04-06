<?php
session_start();
require_once("fonction.php");

$message="";
if(isset($_SESSION['username']))
{
    if(isset($_POST['submit']) && $_POST['submit'] == 'Valider')
    {
        $nom = $_POST['nom'] ?? "";
        $prenom = $_POST['prenom'] ?? "";
        $mail = $_POST['mail'] ?? "";
        $adresse = $_POST['adresse'] ?? "";
        
        if(!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            $message = '<div class="message">mail invalide</div>';    
            exit;
        }

        acheteur($dbh, $nom, $prenom, $mail, $adresse);
        panier_vendu();
        
        $message = <<< hola
            <div class="message">
                Bravo, vos articles sont deja en route
            </div>

            
        hola;
    }

    $body = <<<EOT
        <link rel="stylesheet" href="css/boutique.css">
        <a href="Boutique.php">
            <button type="submit">Continuer à acheter</button>
        </a>

        <form method="POST" action="Paiement.php">
            Nom :<input type="text" name="nom"><br>
            Prenom :<input type="text" name="prenom"><br>
            Mail : <input type="email" name="mail" required><br> 
            Adresse : <input type="text" name="adresse" required><br>
            <input type="submit" name="submit" value="Valider"> 
            $message
        </form>
    EOT;
}
else
{
    header("Location: Inscription.php");
    exit;
}

creation_page("Paiement", $body);