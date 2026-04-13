<?php
require_once "../7_fichier_fonction/fonction.php";
require_once('../7_fichier_fonction/fonction_boutique.php');
session_start();

$body = "";

$body .= <<<hola

        <header>
            <nav class="navboutique">
                <h1>Boutique</h1>
                <div class="panier">
                    <a href="panier.php">
                        <img src="images_boutique/panier.png" alt="" width="90%">
                    </a>
                </div>
            </nav>
        </header>
hola;

$produits = boutique($dbh);

$supprimer = '<select name="supprimer[]" value multiple>';
foreach ($produits as $p)
{
    $supprimer .= " <option value='{$p['id']}'>{$p['nom']}";
}
$supprimer .= '</select>';

$Login = $_SESSION['username'] ?? null;

////////////////////////
///     ADMIN       ///
//////////////////////
if(role($dbh,$Login) == 2)
{ 
    $body .= <<< hola
        <div class="grilledev">
            <div class="developpeur">
                <h3>Ajouter un article</h3>
                <form method="POST" enctype="multipart/form-data">
                    Type <select name="type">
                            <option value="vetement">vetement
                            <option value="objet">objet
                        </select> <br>
                    Nom <input type="text" name="nom" required> <br>
                    Description <input type="text" name="description" required><br>
                    Prix <input type="number" name="prix" min=1 required><br>
                    Image <input type="file" name="image" required><br>
                    Quantite <input type="number" name="quantite" min=1 required><br>
                    <button type="submit" name="ajouter"> Ajouter </button><br><br>
                </form>
                <form method="POST">
                    <h3>Supprimer un article</h3><br>
                    {$supprimer}
                    <button type="submit" name="supprimer_art">Supprimer</button>
                </form> 
            </div>
        </div>
    hola;

      
    if(isset($_POST['ajouter']))
    {
        if(!isset($_FILES['image']) || $_FILES['image']['error'] != 0)
        {
            echo "Erreur upload image";
            exit;
        }

        $type = $_POST['type'];
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $prix = $_POST['prix'];
        $quantite = $_POST['quantite'];
        $imageName = $_FILES['image']['name'];

        $extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];

        if(!in_array($extension, $extensionsAutorisees))
        {
            echo 'Extension pas autorisé';
            exit;
        }

        $tmpName = $_FILES['image']['tmp_name'];
        
        if(getimagesize($tmpName) === false)
        {
            echo "Fichier invalide";
            exit;
        }

        $nouveauNom = uniqid() . '.' . $extension;
        $chemin = 'images_boutique/' . $nouveauNom;

        move_uploaded_file($tmpName, $chemin);
        ajouter_article($dbh, $type, $nom, $description, $prix, $chemin, $quantite);

        echo 'article ajouté';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

if (isset($_POST['supprimer_art']) && !empty($_POST['supprimer']))
{
    //delete_article($dbh, $_POST['supprimer']);
    foreach ($_POST['supprimer'] as $id)
    {
        delete_article($dbh, $id);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}



////////////////////////////
//  AFFICHAGE PRODUITS  ////
///////////////////////////
$body .= <<< hola
        <section class="sgrille">
                <div class="grille">  
hola;

foreach ($produits as $p)
{   
    if ($p['quantite'] > 0)
    {
        $nom = $p['nom'];

        $body .= <<< hola
                <div class="produit">
                    
                        <div class="image">
                            <img src= {$p['image']} alt="" width="100%">
                        </div>
                        <div class="textes">
                            
                            <h4 class="prodName">{$p['nom']}</h4>
                            <p class="description">{$p['description']}.</p>
                            <h4 class="prix">{$p['prix']}€</h4> 
                            <h5>Quantité: {$p['quantite']}<h5>
                        </div>
                        <div class="boutons">
                            <button class="details" onclick="window.location.href='details.php?id={$p['id']}'">Details</button>    
                        </div>
                </div>
        hola;
    }
    else
    {
        $noStock = 'Victime de son succes';   
        $body .= <<< hola
                <div class="produit">
                    <div class="image">
                        <img src= {$p['image']} alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">{$p['nom']}</h4>
                        <p class="description">{$p['description']}.</p>
                        <h4 class="prix">{$p['prix']}€</h4> 
                        <h5>Quantité: 0/{$noStock}</h5>
                    </div>
                    <div class="boutons">
                        <button type="button" class="details" onclick="window.location.href='details.php?id={$p['id']}'">Details</button>
                        
                    </div>
                </div>
        hola;
    }
}
    $body .= <<<hola
                </div>
        </selection>
    hola;

    
// if (isset($_POST['supprimer_art']) && !empty($_POST['supprimer']))
// {
//     //delete_article($dbh, $_POST['supprimer']);
//     foreach ($_POST['supprimer'] as $id)
//     {
//         delete_article($dbh, $id);
//     }
//     header("Location: " . $_SERVER['PHP_SELF']);
//     exit;
// }

creation_page('Boutique', $body, '<link rel="stylesheet" href="../css/boutique.css">');
