<?php
require_once "../7_fichier_fonction/fonction.php";
session_start();

//debug();



$body = <<<EOT
<h1>DevBlog</h1>
<h2>Meet the team behind Masked!</h2>


<div class="team-container">

    
    <div class="team-card">
        <img src="images_devblog/Matthias.png" alt="Matthias">
        <p>C'est bibi</p>
    </div>

    
    <div class="team-card">
        <img src="images_devblog/Sexy_Charles.JPG" alt="Sexy_Charles">
        <p>Wow</p>
    </div>

    
    <div class="team-card">
        <img src="images_devblog/Jason.jpeg" alt="Jason">
        <p>Mashallah</p>
    </div>

    
    <div class="team-card">
        <img src="images_devblog/Arabe.JPG" alt="Arabe">
        <p>Arabe</p>
    </div>

    <div class="team-card">
        <img src="images_devblog/Victor.jpg" alt="Victor">
        <p>Mr TD</p>
    </div>

</div>

EOT;


creation_page("DevBlog", $body, '<link rel="stylesheet" href="../css/DevBlog.css">');

?>