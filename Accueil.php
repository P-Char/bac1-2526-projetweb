<?php
echo 'GET';
var_dump($_GET);

echo '<br>POST';
var_dump($_POST);

// echo '<br>SESSION';
// var_dump($_SESSION);

$debut_html = <<<EOT
<!doctype html>
<html>
    <head>
        <title>Accueil</title>
    </head>
    <body>
EOT;
$body = '';

$formulaire_navigation = <<<EOT
	<form method="GET">
		<button type="submit" formaction="Boutique.php">Boutique</button>
        <button type="submit" formaction="DevBlog.php">Devblog</button>
        <button type="submit" formaction="Lore.php">Lore</button>
        <button type="submit" formaction="SpeedRun.php">SpeedRun</button>
    </form>
EOT;

$body .= $formulaire_navigation;

$fin_html = <<<EOT
    </body>
</html>
EOT;

echo $debut_html.$body.$fin_html;
?>
