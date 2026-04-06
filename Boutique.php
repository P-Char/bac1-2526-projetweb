
<?php

session_start();
require_once('fonction.php');

if(!isset($_SESSION['panier']))
{
    $_SESSION['panier'] = [];
}

if(empty($_SESSION['ajouter_item']))
{
    header('Location: ajouter_item_boutique.php');
    exit;
}


$body = <<<hola
        <link rel="stylesheet" href="css/boutique.css">
        
        <header>
            <nav>
                <h1>Boutique</h1>
                <div class="panier">
                    <a href="panier.php">
                        <img src="images/panier.png" alt="" width="90%">
                    </a>
                </div>
            </nav>
        </header> 
        <section class="sgrille">
            <div class="grille">  
hola;

$produits = boutique($dbh);

if ($produits == null)
{
    $_SESSION['ajouter_item'] = false;
    header("Location: ajouter_item_boutique.php");
    exit;
}

foreach ($produits as $p)
{   
    if ($p['quantite'] > 0)
    {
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
                        <h5>Quantité: 0/{$noStock}<h5>
                    </div>
                    <div class="boutons">
                        <button class="details" onclick="window.location.href='details.php?id={$p['id']}'">Details</button>
                        
                    </div>
                </div>
        hola;
    }
}

$body .= <<<hola
                
            </div>
        </section>
hola;

creation_page('Boutique', $body);
