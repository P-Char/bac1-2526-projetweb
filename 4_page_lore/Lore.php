<?php
require_once "../7_fichier_fonction/fonction.php";

session_start();

//debug();

$body = <<<EOT
<h1>Lore</h1>

<div class="lore-container">
<p>Dans un monde paradisiaque nommé Masked, quatre tribus vivaient en harmonie depuis des millénaires.
Chacune protégeait et portait un Masque Ancestral, relique d’une ancienne énergie primordiale.</p>

<ul>
    <li>La tribu de la jungle, gardienne de la vie.</li>
    <li>La tribu du sable, maîtresse de la terre et de la fertilité.</li>
    <li>La tribu de l’eau, protectrice des profondeurs et des esprits.</li>
    <li>La tribu du vent, messagère des Dieux.</li>
</ul>

<p>Chaque masque contenait une fraction d’un pouvoir oublié : 
<span class="lore-highlight">l’essence de pandore</span>.</p>

<p>Une légende racontait que si les quatre masques étaient réunis et portés en même temps, 
une puissance inimaginable serait libérée capable de sauver ou de détruire le monde.</p>

<p>Un jour, le ciel s’assombrit et d’immenses vaisseaux traversent les nuages. 
Les envahisseurs venaient d’un monde qu’ils avaient vidé de ses ressources. 
Leur planète n’était plus qu’un désert toxique.</p>

<p>Leur objectif : prendre Masked et absorber son énergie vitale.</p>

<p>Les tribus essayèrent de résister, mais les envahisseurs possédaient une technologie avancée 
capable de neutraliser les pouvoirs élémentaires. Les chefs tribaux furent capturés. 
Les masques dispersés.</p>

<p>Dans les profondeurs de la forêt vivait un jeune orphelin de la tribu de la Jungle nommé (nom). 
Une nuit, alors qu’il fuyait les envahisseurs, le Masque de la Jungle se mit à briller devant lui.</p>

<p>Le masque l’avait choisi.</p>

<p>Une vision lui ordonna de retrouver les trois autres masques et de restaurer leur pouvoir.</p>

<p>À mesure que (nom) réunit les masques, il comprend que ces artefacts ne sont pas des armes… 
mais le cœur vivant de Masked.</p>
</div>
EOT;


creation_page("Lore", $body, '<link rel="stylesheet" href="../css/Lore.css">');
?>