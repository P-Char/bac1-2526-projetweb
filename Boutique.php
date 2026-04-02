<?php
require_once "fonction.php";


$body = <<<EOT
    
EOT;

creation_page("Boutique", $body);
?>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/boutique.css">
    <title>Boutique</title>
</head>


<body>
    <header>
        <nav>
            <h1>Boutique</h1>
            <div class="panier"><img src="images/panier.png" alt="" width="80%"></div>
        </nav>
    </header> 
    <section class="sgrille">
        <div class="grille">
            <div class="produit">
                <div class="image">
                    <img src="images/Matt.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque de l'air</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>

                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        
            <div class="produit">
                <div class="image">
                    <img src="images/Adel.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque du sable</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>

                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        
            <div class="produit">
                <div class="image">
                    <img src="images/Jason.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque de l'eau</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>

                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        
            <div class="produit">
                <div class="image">
                    <img src="images/Char.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque de la foret</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>

                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        
            <div class="produit">
                <div class="image">
                    <img src="images/Matt.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque de l'air</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>

                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        
            <div class="produit">
                <div class="image">
                    <img src="images/Adel.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque du sable</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>

                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        
            <div class="produit">
                <div class="image">
                    <img src="images/Jason.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque de l'eau</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>

                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        
            <div class="produit">
                <div class="image">
                    <img src="images/Char.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Masque de la foret</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>
                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>

            <div class="produit">
                <div class="image">
                    <img src="images/Matt.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Mug</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>
                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>

            <div class="produit">
                <div class="image">
                    <img src="images/Adel.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">Pull</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>
                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>

            <div class="produit">
                <div class="image">
                    <img src="images/Jason.jpeg" alt="" width="100%">
                </div>
                <div class="textes">
                    <h4 class="prodName">T-Shit</h4>
                    <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quam, vero.</p>
                    <h4 class="prix">45e</h4> 
                </div>
                <div class="boutons">
                    <button class="details">Details</button>
                    <button class="ajouter">Ajouter au panier</button>
                </div>
            </div>
        </div>
    </section>
</body>




