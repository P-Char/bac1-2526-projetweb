<?php
require_once "../7_fichier_fonction/fonction.php";

session_start();

//debug();

$body = <<<EOT
<h1>Lore</h1>
<p> Dans un monde paradisiaque nommé Masked, quatre tribus vivaient en harmonie depuis des millénaires.
Chacune protégeait et portait un Masque Ancestral, relique d’une ancienne énergie primordiale.
•	 La tribu de la jungle, gardienne de la vie.
•	 La tribu du sable, maîtresse de la terre et de la fertilité. 
•	 La tribu de l’eau, protectrice des profondeurs et des esprits.
•	 La tribu du vent, messagère des Dieux.
Chaque masque contenait une fraction d’un pouvoir oublié : l’essence de pandore.
Une légende racontait que si les quatre masques étaient réunis et portés en même temps, une puissance inimaginable serait libérée capable de sauver ou de détruire le monde.
Un jour, le ciel s’assombrit et d’immenses vaisseaux traversent les nuages. Les envahisseurs, venaient d’un monde qu’ils avaient vidé de ses ressources. Leur planète n’était plus qu’un désert toxique. 
Leur objectif est prendre Masked et prendre son énergie vitale.
Les tribus essayèrent de résister, mais les envahisseurs possédaient une technologie avancée capable de neutraliser les pouvoirs élémentaires. Les chefs tribaux se font capturés. Les masques furent dispersés.
Dans les profondeurs de la forêt vivait un jeune orphelin issu de la tribu de la Jungle nommé (j’ai pas de blaze). 
Un soir, alors que les envahisseurs le poursuivaient, le Masque de la Jungle se mit à briller devant lui.
Le masque l’avait choisi.
Soudain une vision lui dit de retrouvez les 3 autres masques disparus et reconstituer leur pouvoir.
À mesure que (nom) réunit les masques, il comprend que Les masques ne sont pas juste une arme, Ils sont le cœur vivant de Masked. </p>
EOT;

creation_page("Lore", $body, '<link rel="stylesheet" href="css/Lore.css">');
?>