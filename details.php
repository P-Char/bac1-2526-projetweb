<?php


session_start();
$start = <<<hola
<!doctype html>
    <head>
        <meta charset="utf-8">
        <title>Details</title>
        <link rel="stylesheet" href="css/boutique.css">
    </head>
    </body>
hola;

$body = <<<hola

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
hola;

$id = $_GET['id'];

echo $id;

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

$noms = [
    1 => "Tshirt Air",
    2 => "T-shirt Fire",
    3 => "T-shirt Eau",
    4 => "T-shirt foret",
    5 => "Combo t-shirts",
    6 => "T-shirt",
    7 => "Pull",
    8 => "Manette Playstation 5",
    9 => "Manette Xbox",
    10 => "Stickers",
    11 => "Mug"
];

$prix_list = [
    1 => 45,
    2 => 45,
    3 => 45,
    4 => 45,
    5 => 125,
    6 => 45,
    7 => 85,
    8 => 125,
    9 => 125,
    10 => 15,
    11 => 45
];


$image = $images[$id] ?? "images/defaut.png";
$nom = $noms[$id] ?? "comming soon";
$prix = $prix_list[$id] ?? 0;

if(isset($id))
{   
    $body .= <<< hola
        <form action="update_panier.php" method="GET">
            <div class="produit">
                <div class="image">
                    <img src="$image" width='100%'>
                </div>
                <div class="textes">
                    <h4 class="prodName">$nom</h4>
                    <p class="description">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Sapiente explicabo maxime rerum odio a iure modi voluptas laboriosam hic, perferendis, consequatur sit soluta aspernatur fuga. Temporibus voluptatum quae ipsum vero veniam sed quis commodi sint blanditiis saepe! Sed, minima mollitia laborum id amet velit praesentium rerum ipsam laboriosam officiis autem.</p> 
            
                    <select name="taille">
                        <option value="XS">XS
                        <option value="S">S
                        <option value="M">M
                        <option value="L">L
                        <option value="XL">XL
                        <option value="2XL">2XL
                    </select>
                    <h4 class="prix">{$prix}€</h4> 
                </div>
                    
                    <div class="boutons">
                        <input type="hidden" name="id" value="$id">
                        <button type="submit" class="panier">Ajouter au panier</button>
                    </div> 

            </div> 
        </form>
    hola;
}


$end = <<< hola
    </body>
</html>
hola;

echo $start.$body.$end;
?>