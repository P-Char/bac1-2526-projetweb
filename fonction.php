<?php
function creation_page($title, $bodyContent) {
    
    $debut_html = <<<EOT
    <!doctype html>
    <html>
        <head>
            <title>$title</title>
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
    <button type="submit" formaction="Inscription.php">Inscription</button>
</form>
EOT;

    $fin_html = <<<EOT
        </body>
    </html>
    EOT;

    echo $debut_html.$formulaire_navigation.$bodyContent.$fin_html;

}

?>