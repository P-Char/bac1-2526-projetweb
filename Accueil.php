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
		<label for="selectPage">Choisissez une page : </label>
		<select name="page" id="selectPage">
			<option value="Inscription.php">Inscription
            <option value="Boutique.php">Boutique
            <option value="Lore.php">Lore
            <option value="SpeedRun.php">SpeedRun
        </select>
        <button type="submit">Go</button>
    </form>
EOT;

$body .= $formulaire_navigation;

$fin_html = <<<EOT
    </body>
</html>
EOT;

echo $debut_html.$body.$fin_html;
?>
