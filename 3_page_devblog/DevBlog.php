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
        <p>CEO & Creative Director</p>
    </div>

    
    <div class="team-card">
        <img src="images_devblog/BGCharles.png" alt="BGCharles">
        <p>Lead Character Artist</p>
    </div>

    
    <div class="team-card">
        <img src="images_devblog/BGJason.JPG" alt="BGJason">
        <p>Lead Writer</p>
    </div>

    
    <div class="team-card">
        <img src="images_devblog/BGAdel.jpg" alt="BGAdel">
        <p>Senior Gameplay Programmer</p>
    </div>

    <div class="team-card">
        <img src="images_devblog/BGVictor.jpg" alt="BGVictor">
        <p>Music Composer</p>
    </div>

</div>

EOT;


creation_page("DevBlog", $body, '<link rel="stylesheet" href="../css/DevBlog.css">');

?>