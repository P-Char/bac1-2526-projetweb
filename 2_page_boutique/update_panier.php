<?php
require_once "../7_fichier_fonction/fonction.php";
require_once('../7_fichier_fonction/fonction_boutique.php');
session_start();


$id= $_POST['id'] ?? null;

// AJOUTER ARTICLE DANS PANIER (DEPUIS LA BOUTIQUE)
if($id !== null)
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

    // si l'article n'est pas encore dans le panier on l'ajoute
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

// SUPPRIMER ARTICLE
if(isset($_POST['supprimer']))
{   
    // boucle pour chaque item de cet article
    foreach($_POST['supprimer'] as $index)
    {
        $item = $_SESSION['panier'][$index];
                    
        for ($i = 0; $i < $item['quantite']; $i++)
        {
            rajouter_stock($dbh, $item['id']);
        }
        unset($_SESSION['panier'][$index]);
    }
    $_SESSION['panier'] = array_values($_SESSION['panier']); // relance la session
}

// RENVOYER TOUT LES ARTICLES DANS LA DB et desactive la session panier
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

// QUANTITE MEME ARTICLE
if(isset($_POST['quantite']))
{
    foreach ($_POST['quantite'] as $index => $qte) 
    {
        if (!isset($_SESSION['panier'][$index])) continue; // sort et passe au prochain prod
            
        $panierQte = $_SESSION['panier'][$index]['quantite'];
        $idProd = $_SESSION['panier'][$index]['id'];

        // Si augmente quantité article
        if ($qte > $panierQte)
        {
            $difference = $qte - $panierQte; 

            // $stock = stock_prod($dbh, $idProd);
 
            // if($stock < $difference) // si le stock est inferi
            // {
            //     $_SESSION['panier'][$index]['quantite'] = $panierQte;
            // }
            // else
            // {
               // retire du stock
            for( $i = 0; $i < $difference; $i++)
            {
                perd_stock($dbh, $idProd);
            } 
            // }
        }
            
        // si diminue la quantité article
        if ($qte < $panierQte)
        {
            $difference = $panierQte - $qte;

            for ($i = 0; $i < $difference; $i++)
            {
                rajouter_stock($dbh,$idProd);
            } 
        }
        $_SESSION['panier'][$index]['quantite'] = $qte;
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

?>