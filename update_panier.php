
<?php

session_start();

$id = $_GET['id'] ;

$taille = $_GET['taille'];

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

$prix = $prix_list[$id] ?? 0;
$nom = $noms[$id] ?? "comming soon";

// AJOUTER ARTICLE DANS PANIER
if(isset($noms[$id], $prix_list[$id]))
{
    if ($id < 7)
    {
        $_SESSION['panier'][] = [
        "id" => $id,
        "nom" => $nom,
        "taille" => $taille,
        "prix" => $prix
        ];
        
    }
    else
    {
        $_SESSION['panier'][] = [
        "id" => $id,
        "nom" => $nom,
        "prix" => $prix
        ];
    }
}


// VIDER
if(isset($_POST['vider']))
{
    unset($_SESSION['panier']);
}

// SUPPRIMER ARTICLE
if(isset($_POST['supprimer']))
{
    foreach($_POST['supprimer'] as $id)
    {
        foreach($_SESSION['panier'] as $index => $item)
        {
            if ($item['id'] == $id)
            {
                unset($_SESSION['panier'][$index]);
            }
        }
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
        }
    }
}

header("Location: panier.php");
exit;