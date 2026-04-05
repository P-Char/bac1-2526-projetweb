<?php
session_start();

if (empty($_SESSION['panier']))
{
    echo 'panier vide';
    echo '<form action="Boutique.php" method="POST">
            <button type="submit">Revenir a la boutique</button>
        </form>';
    exit;
}

$images = [
    1 => "images/Matt.jpeg",
    2 => "images/Adel.jpeg",
    3 => "images/Jason.jpeg",
    4 => "images/Char.jpeg",
    5 => "images/ComboTshirt.png",
    6 => "ComboTshirt.png",
    7 => "images/pull.png",
    8 => "images/manettePlay.png",
    9 => "images/manetteXbox.png",
    10 => "images/Sticker.png",
    11 => "images/Mug.png"
];

$debut = <<<hola
<!doctype html>
    <head>    
        <meta chartset="utf-8">
        <title>Panier</title>
        <link rel="stylesheet" href="css/boutique.css">
    </head>
    <body>
hola;

$body = <<<hola
        <a href="Boutique.php">
            <button type="submit">Continuer à acheter</button>
        </a>
        
        <form action="update_panier.php" method="POST">
            <button type="submit" name="vider">Vider le panier</button>
        
hola;
$total = 0;

foreach ($_SESSION['panier'] as $index => $item)
{
    $image = $images[$item['id']] ?? "images/defaut.png";
    
    $qte = $item['quantite'] ?? 1;
    $total += $item['prix'] * $qte;

    $body .= <<<hola
    <div class="grille">
        <div class="produit">

            <div class="image">
                <img src="$image" width="100%">
            </div>

            <div class="textes">
                
                <strong>{$item['nom']}</strong><br>
                Taille: {$item['taille']}<br>
                Prix: {$item['prix']} €<br><br>
                
                
                    <select name="quantite[$index]">
                        <option value="1" <?= ($qte == 1 ? 'selected' : '') ?>>1
                        <option value="2" <?= ($qte == 2 ? 'selected' : '') ?>>2
                        <option value="3" <?= ($qte == 3 ? 'selected' : '') ?>>3
                        <option value="4" <?= ($qte == 4 ? 'selected' : '') ?>>4
                    </select>
                    <button type="button" name="update">Mettre a jour</button>

                <input type="checkbox" name="supprimer[]" value=$index>Supprimer


            </div>
        </div>
    </div>
    
    hola;

}


$end = <<<hola
            <button type="submit" name=>Supprimer les articles coché</button>
    </body>
</html>
hola;

echo $debut.$body.$end;

echo '<div class="prixTotal">';
    echo '<h3>Total: '.$total.' €</h3>';
echo '</div>';

?>