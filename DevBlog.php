<?php
require_once "fonction.php";
session_start();

//debug();



$body = <<<EOT
<h1>DevBlog</h1>
<h2>Meet the team behind Masked!</h2>


<div class="team-container">

    
    <div class="team-card">
        <img src="images/Matt.jpeg" alt="Matt">
        <p>Chef de projet</p>
    </div>

    
    <div class="team-card">
        <img src="images/Char.jpeg" alt="Char">
        <p>Un gros</p>
    </div>

    
    <div class="team-card">
        <img src="images/Jason.jpeg" alt="Jason">
        <p>Un super gros</p>
    </div>

    
    <div class="team-card">
        <img src="images/Adel.jpeg" alt="Adel">
        <p>Arabe</p>
    </div>

</div>

EOT;


creation_page("DevBlog", $body, '<link rel="stylesheet" href="css/DevBlog.css">');

?>