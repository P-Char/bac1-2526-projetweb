<?php
require_once "fonction.php";

session_start();

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$body = <<<hola

hola;

creation_page("Boutique", $body);
    
?>

<!doctype html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css/boutique.css">
        <title>Boutique</title>
    </head>

    <body>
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

                <div class="produit">
                    <div class="image">
                        <img src="images/Matt.jpeg" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">Tshirt Air</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">45€</h4> 
                    </div>
                    <div class="boutons">
                        <button class="details" onclick="window.location.href='details.php?id=1'">Details</button>
                        
                    </div>
                </div>
                        
                <div class="produit">
                    <div class="image">
                        <img src="images/Adel.jpeg" alt="" width="100%">
                    </div>
                    <div class="textes">
                            <h4 class="prodName">T-shirt Fire</h4>
                            <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                            <h4 class="prix">45€</h4> 
                    </div>

                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=2'">Details</button>
                    </div>
                </div>
                    
                <div class="produit">
                    <div class="image">
                        <img src="images/Jason.jpeg" alt="" width="100%">
                    </div>
                        <div class="textes">
                        <h4 class="prodName">T-shirt Eau</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">45e</h4> 
                    </div>
                    
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=3'">Details</button>
                    </div>
                </div>
                    
                <div class="produit">
                    <div class="image">
                    <img src="images/Char.jpeg" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">T-shirt Foret</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">45€</h4> 
                    </div>
                    
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=4'">Details</button>
                    </div>
                </div>
                    
                <div class="produit">
                    <div class="image">
                        <img src="images/ComboTshirt.png" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">Combo T-shirts</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">125€</h4> 
                    </div>
                    
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=5'">Details</button>
                    </div>
                </div>
                
                <div class="produit">
                    <div class="image">
                        <img src="images/Tshirt.png" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">T-Shit</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">45€</h4> 
                    </div>
                    <div class="boutons">
                        <<button class="details"onclick="window.location.href='details.php?id=6'">Details</button>
                    </div>
                </div>

                <div class="produit">
                    <div class="image">
                        <img src="images/Pull.png" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">Pull</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">45€</h4> 
                    </div>
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=7'">Details</button>
                    </div>
                </div>

                <div class="produit">
                    <div class="image">
                        <img src="images/manettePlay.png" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">Manette Playstation 5</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">95€</h4> 
                    </div>
                    
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=8'">Details</button>
                    </div>
                </div>
            
                <div class="produit">
                    <div class="image">
                        <img src="images/manetteXbox.png" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">Manette Xbox</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">45€</h4> 
                    </div>
                
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=9'">Details</button>
                    </div>
                </div>
                
                <div class="produit">
                    <div class="image">
                        <img src="images/Sticker.png" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">Stickers</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">10€</h4> 
                    </div>
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=10'">Details</button>
                    </div>
                </div>

                <div class="produit">
                    <div class="image">
                        <img src="images/Mug.png" alt="" width="100%">
                    </div>
                    <div class="textes">
                        <h4 class="prodName">Mug</h4>
                        <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                        <h4 class="prix">45€</h4> 
                    </div>
                    <div class="boutons">
                        <button class="details"onclick="window.location.href='details.php?id=11'">Details</button>
                    </div>
                </div>

            </div>
        </section>

        <h2>Bottom</h2>



    </body>
</html>


