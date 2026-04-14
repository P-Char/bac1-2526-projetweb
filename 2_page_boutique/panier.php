<?php
require_once "../7_fichier_fonction/fonction.php";
require_once('../7_fichier_fonction/fonction_boutique.php');
session_start();

if(!isset($_SESSION['panier']))
{
    $_SESSION['panier'] = [];
}

// Debug produit fantome
// filtre qui verifie l'id des le debut
foreach($_SESSION['panier'] as $i => $item)
{
    if(!isset($item['id']) || $item['id'] === "")
    {
        unset($_SESSION['panier'][$i]);
    }
}
$_SESSION['panier'] = array_values($_SESSION['panier']);

$body = "";

if (empty($_SESSION['panier']))
{
    
    $body .= <<<hola
        <div class="paniervide">
            <p>Panier vide</p>
            <a href="Boutique.php">
                <button type="submit">Revenir a la boutique</button>
            </a>
        </div>
    hola;

    creation_page("Panier", $body,'<link rel="stylesheet" href="../css/panier.css">');
    exit;
}

$body .= <<<hola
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

$body .= <<<EOT
<a href="Boutique.php">
    <button type="submit">Continuer à acheter</button>
</a>

<form action="update_panier.php" method="POST">
    <button type="submit" name="vider">Vider le panier</button>

EOT;

$total = 0;

foreach ($_SESSION['panier'] as $index => $item)
{
    $image = $item['image'] ?? "images_boutique/defaut.png";
    $qte = $item['quantite'] ?? 1;

    $total += $item['prix'] * $qte;

    // $sel1 = ($qte == 1) ? "selected" : "";
    // $sel2 = ($qte == 2) ? "selected" : "";
    // $sel3 = ($qte == 3) ? "selected" : "";
    // $sel4 = ($qte == 4) ? "selected" : "";
    // $sel5 = ($qte == 5) ? "selected" : "";

    $taille = "";
    if ($item['type'] == 'vetement'){
        $taille = "Taille: {$item['taille']}<br>";
    }

    $stock = stock_prod($dbh, $item['id']);
    $maxProd = $stock + $qte; 
    
    $option = "";
    for ($i = 1; $i <= $maxProd; $i++) // boucle pour changer la quantité des prods depuis le panier
    {
        $selected = ($qte == $i) ? "selected" : "";
        $option .= "<option value ='$i' $selected>$i</option>";
    }
    
    $body .= <<<hola
    <div class="grille">
        <div class="produit">

            <div class="image">
                <img src="$image" width="100%">
            </div>

            <div class="textes">
                <strong>{$item['nom']}</strong><br>
                
                $taille    
                
                Prix: {$item['prix']} €<br><br>
                    Quantité actuelle: {$item['quantite']}<br>
                    <select name="quantite[$index]">
                        {$option}
                    </select>

                    <button type="submit" name="update">Mettre a jour</button>
                    <div class="supprimer-ligne">
                        <input type="checkbox" name="supprimer[]" value="$index" id="sup$index">
                        <label for="sup$index">Supprimer</label>
                    </div>
            </div>
        </div>
    </div>
    hola;
}

$body .= <<<hola
            <div class="prixTotal">
                <h3>Total: {$total}€</h3>
            </div>
            <div class="payer">
                    <button type="submit" name="payer">Payer</button>
            </div>
        </form>
hola;

creation_page("Panier", $body,'<link rel="stylesheet" href="../css/panier.css">');
?>