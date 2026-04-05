<?php
function creation_page($title, $bodyContent) {
    
    $debut_html = <<<EOT
    <!doctype html>
    <html>
        <head>
            <title>$title</title>
            <link rel="stylesheet" href="css/accueil.css">
        </head>
        <body>
    EOT;

    $formulaire_navigation = <<<EOT
<form method="GET">
    <button type="submit" formaction="Accueil.php">Masked</button>
    <button type="submit" formaction="Boutique.php">Boutique</button>
    <button type="submit" formaction="DevBlog.php">Devblog</button>
    <button type="submit" formaction="Lore.php">Lore</button>
    <button type="submit" formaction="SpeedRun.php">SpeedRun</button>
    <!--- Aller vers la page login -->
    <button type="submit" formaction="Login.php">Connection</button>
    <!--- Déconnection explicite --->
    <input type="submit" formaction="Login.php" name="logout" value="Se déconnecter" /> <br>
</form>
EOT;

    $fin_html = <<<EOT
        </body>
    </html>
    EOT;

    echo $debut_html.$formulaire_navigation.$bodyContent.$fin_html;

}
function debug(){
    echo 'GET';
    var_dump($_GET);

    echo '<br>POST';
    var_dump($_POST);

    if(isset($_SESSION['username']))
    {
        echo '<br>SESSION';
        var_dump($_SESSION);
    }

 }
?>