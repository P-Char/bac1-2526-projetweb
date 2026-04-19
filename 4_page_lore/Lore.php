<?php
require_once "../7_fichier_fonction/fonction.php";
session_start();
$body = <<<EOT
<h1>Lore</h1>
<div class="lore-container">
<p>Dans un monde paradisiaque nommé Masked, quatre tribus vivaient en harmonie depuis des millénaires. Chacune protégeait et portait un Masque Ancestral, relique d'une ancienne énergie primordiale.</p>
<ul class="tribes-list">
    <li class="tribe-item">
        <div class="tribe-text">
            <h2>Tribu de la Jungle</h2>
            <p>gardienne de la vie</p>
            <button class="btn-savoir-plus" onclick="toggleLore(this)">En savoir plus ▼</button>
            <div class="lore-details">
                <p>Maîtres de la jungle, ils communiquent avec les animaux et les plantes. Leur masque ancestral pulse d'une énergie verte et organique. Leur masque leurs procurents le pouvoir de se suspendre pour se déplacer plus facilement.</p>
            </div>
        </div>
        <div class="tribe-image">
            <img src="image_lore/tribuJungle.png" alt="Tribu de la Jungle">
        </div>
    </li>
    <li class="tribe-item">
        <div class="tribe-text">
            <h2>Tribu du Sable</h2>
            <p>maîtresse de la terre et de la fertilité</p>
            <button class="btn-savoir-plus" onclick="toggleLore(this)">En savoir plus ▼</button>
            <div class="lore-details">
                <p>Gardiens des déserts et des ruines antiques, ils font fleurir les terres arides. Leur masque ancestral n'est pas très impressionant mais procure le pouvoir de faire des mouvement très rapide.</p>
            </div>
        </div>
        <div class="tribe-image">
            <img src="image_lore/tribuSable.png" alt="Tribu du Sable">
        </div>
    </li>
    <li class="tribe-item">
        <div class="tribe-text">
            <h2>Tribu de l'Eau</h2>
            <p>protectrice des profondeurs et des esprits</p>
            <button class="btn-savoir-plus" onclick="toggleLore(this)">En savoir plus ▼</button>
            <div class="lore-details">
                <p>Liés aux océans et aux rivières, ils peuvent parler aux esprits et guérir les blessures. Leur masque ancestral scintille d'un bleu profond et procure le pouvoir de marcher et respirer sous l'eau.</p>
            </div>
        </div>
        <div class="tribe-image">
            <img src="image_lore/tribuEau.png" alt="Tribu de l'Eau">
        </div>
    </li>
    <li class="tribe-item">
        <div class="tribe-text">
            <h2>Tribu du Vent</h2>
            <p>messagère des Dieux qui réunit toutes les tribus</p>
            <button class="btn-savoir-plus" onclick="toggleLore(this)">En savoir plus ▼</button>
            <div class="lore-details">
                <p>Voyageurs du ciel, ils portent les messages entre les tribus et les Dieux. Ils sont présent en ce monde pour répendre la paix.</p>
            </div>
        </div>
        <div class="tribe-image">
            <img src="image_lore/tribuVent.png" alt="Tribu du Vent">
        </div>
    </li>
</ul>
<p>Chaque masque contenait une fraction d'un pouvoir oublié : <span class="lore-highlight">l'essence de pandore</span>.</p>
<p>Une légende racontait que si les quatre masques étaient réunis et portés en même temps, une puissance inimaginable serait libérée capable de sauver ou de détruire le monde.</p>
<p>Un jour, le ciel s'assombrit et d'immenses vaisseaux traversent les nuages. Les envahisseurs venaient d'un monde qu'ils avaient vidé de ses ressources. Leur planète n'était plus qu'un désert toxique.</p>
<p>Leur objectif : prendre Masked et absorber son énergie vitale.</p>
<p>Les tribus essayèrent de résister, mais les envahisseurs possédaient une technologie avancée capable de neutraliser les pouvoirs élémentaires. Les chefs tribaux furent capturés. Les masques dispersés.</p>
<p>Dans les profondeurs de la forêt vivait un jeune orphelin de la tribu de la Jungle nommé Dain. Une nuit, alors qu'il fuyait les envahisseurs, le Masque de la Jungle se mit à briller devant lui.</p>
<p>Le masque l'avait choisi.</p>
<p>Une vision lui ordonna de retrouver les trois autres masques et de restaurer leur pouvoir.</p>
<p>À mesure que Dain réunit les masques, il comprend que ces artefacts ne sont pas des armes… mais le cœur vivant de Masked.</p>

<div class="btn-retour-container">
    <a href="../1_page_accueil/accueil.php" class="btn-retour">← Retour à l'accueil</a>
</div>

</div>

<script>
function toggleLore(btn) {
    const details = btn.nextElementSibling;
    const isOpen = details.classList.contains('open');
    details.classList.toggle('open');
    btn.textContent = isOpen ? 'En savoir plus ▼' : 'Réduire ▲';
}
</script>
EOT;
creation_page("Lore", $body, '<link rel="stylesheet" href="../css/Lore.css">');
?>