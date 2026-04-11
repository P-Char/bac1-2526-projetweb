<?php
require_once "../7_fichier_fonction/fonction.php";
require_once('../7_fichier_fonction/fonction_boutique.php');
session_start();

$id =$_GET['id'];

$produit = prod_by_ID($dbh, $id);

$body = <<<hola
        
        <title>Details</title>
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

if($produit['quantite'] > 0)
{
    if($produit['type'] == 'vetement')
    {   
        $body .= <<< hola
            <form action="update_panier.php" method="POST">
                <div class="produit">
                    <div class="image">
                        <img src="{$produit['image']}" width='100%'>
                    </div>
                    <div class="textes">
                        <h4 class="prodName">{$produit['nom']}</h4>
                        <p class="description">{$produit['description']}</p> 
                
                        <select name="taille">
                            <option value="XS">XS
                            <option value="S">S
                            <option value="M">M
                            <option value="L">L
                            <option value="XL">XL
                            <option value="2XL">2XL
                        </select>
                        <h4 class="prix">{$produit['prix']}€</h4> 
                    </div>
                        
                        <div class="boutons">
                            <input type="hidden" name="id" value="{$produit['id']}">
                            <button type="submit" class="bouton-panier" name="ajouter">Ajouter au panier</button>
                        </div> 

                </div> 
            </form>
        hola;
    }
    elseif($produit['type'] == 'objet')
    {
        $body .= <<< hola
            <form action="update_panier.php" method="POST">
                <div class="produit">
                    <div class="image">
                        <img src="{$produit['image']}" width='100%'>
                    </div>
                    <div class="textes">
                        <h4 class="prodName">{$produit['nom']}</h4>
                        <p class="description">{$produit['description']}</p> 
                        <h4 class="prix">{$produit['prix']}€</h4> 
                        <h5>Quantité: {$produit['quantite']}<h5>
                    </div>
                        
                        <div class="boutons">
                            <input type="hidden" name="id" value="{$produit['id']}">
                            <button type="submit" class="bouton-panier" name="ajouter">Ajouter au panier</button>
                        </div> 
                </div> 
            </form>
        hola;
    }
}
else
{
    $noStock = 'Victime de son succes';    

    $body .= <<< hola
        <form action="update_panier.php" method="POST">
            <div class="produit">
                <div class="image">
                    <img src="{$produit['image']}" width='100%'>
                </div>
                <div class="textes">
                    <h4 class="prodName">{$produit['nom']}</h4>
                    <p class="description">{$produit['description']}</p> 
 
                    <h5>Quantité: 0/{$noStock}<h5>
                </div>
                    
            </div> 
        </form>
    hola;
}




creation_page("Details", $body,'<link rel="stylesheet" href="../css/details.css">');
?>