<?php
require_once('../7_fichier_fonction/fonction.php');
session_start();


$id= $_POST['id'];

// AJOUTER ARTICLE DANS PANIER
if($_POST['id'])
{
    
    $taille = $_POST['taille'] ?? "";
    $produit = prod_by_ID($dbh, $id);

    $trouve = false;
    // si l'article se trouve deja dans le panier on va faire +1
    foreach ($_SESSION['panier'] as $index => $item)
    {
        if ($item['id'] == $id && $item['taille'] == $taille) 
        {
            $_SESSION['panier'][$index]['quantite'] += 1;
            $trouve = true;
            break;
        }
    }

    if(!$trouve)
    {
        $_SESSION['panier'][] = [
            "id" => $id,
            "type" => $produit['type'],
            "image" => $produit['image'],
            "nom" => $produit['nom'],
            "taille" => $taille,
            "prix" => $produit['prix'],
            "quantite" => 1
            ];
    }
    perd_stock($dbh,$id);

    header("Location: Boutique.php");
    exit;
}

// VIDER
if(isset($_POST['vider']))
{
    foreach($_SESSION['panier'] as $item)
    {
        for($i = 0; $i < $item['quantite']; $i++)
        {
            rajouter_stock($dbh,$item['id']);
        }
    }

    unset($_SESSION['panier']);
    header("Location: panier.php");
    exit;
}

// update le panier
if(isset($_POST['update']))
{
    $_SESSION['panier'] = array_values($_SESSION['panier']);
}

// SUPPRIMER ARTICLE
if(isset($_POST['supprimer']))
{
    foreach($_POST['supprimer'] as $index)
    {
        $item = $_SESSION['panier'][$index];
        rajouter_stock($dbh, $item['id']);
        unset($_SESSION['panier'][$index]);
    }
    $_SESSION['panier'] = array_values($_SESSION['panier']);
}


// QUANTITE MEME ARTICLE
if(isset($_POST['quantite']))
{
    foreach ($_POST['quantite'] as $index => $qte) 
    {
        if (isset($_SESSION['panier'][$index])) 
        {
            $_SESSION['panier'][$index]['quantite'] = (int)$qte;
            perd_stock($dbh,$id);
        }
    }
    $_SESSION['panier'] = array_values($_SESSION['panier']);
}

if(isset($_POST['payer']))
{
    header("Location: Paiement.php");
    exit;
}




header("Location: panier.php");
exit;
