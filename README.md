# bac1-2526-projetweb-g9

L'idée de notre projet Web serait de créer un site internet pour notre jeu vidéo du Projet DotNet.
  - Nous voudrions faire des comptes utilisateurs (pour pourquoi pas ajouter une section speedrun au jeu)
  - Faire une page dédié au Lore du jeu et une autre pour parler des phases de développement
  - Nous voudrions également créer une boutique en ligne de vente de "goodies"

Nous allons nous séparer le travail:

-Charles
boutique.css
Boutique.php
ajout_item_boutique.php
details.php
panier.php
Paiement.php
update_panier.php
fonction.php
  -function ajouter_article($list, $dbh)
  -function boutique($dbh)
  -function prod_by_ID($dbh,$id)
  -function perd_stock($dbh,$id)
  -function rajouter_stock($dbh,$id)
  -function acheteur($dbh,$nom,$prenom,$mail,$adresse)
  -function panier_vendu()
