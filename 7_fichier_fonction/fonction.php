<?php
require_once "../0_connection_db/connectdb.php";

function creation_page($title, $bodyContent, $lien_css) {
    
    $debut_html = <<<EOT
    <!doctype html>
    <html>
        <head>
            <title>$title</title>
            <link rel="stylesheet" href="../css/nav_bar.css">
            {$lien_css}
        </head>
        <body>
    EOT;

    $adminButton = "";

    if(isset($_SESSION['acces']) && $_SESSION['acces'] == 2){
        $adminButton = '<a href="../1_page_accueil/admin_accueil.php" class="btn admin-btn">Page Admin</a>';
    }

    $sBtnConnexion = "";
    $sBtnDeconnexion = "";
    if(!isset($_SESSION['username'])){
        $sBtnConnexion='<a href="../6_connexion/Login.php" class="btn">Connection</a>';
    }
    else{
        $sBtnDeconnexion='<a href="../1_page_accueil/Accueil.php?logout=1" class="logout">Se déconnecter</a>';
    }

    $formulaire_navigation = <<<EOT
    <nav class="navbar">
        <div class="nav-left">
            <a href="../1_page_accueil/Accueil.php" class="logo">Masked</a>
        </div>

        <div class="nav-right">
            <a href="../2_page_boutique/Boutique.php" class="btn">Boutique</a>
            <a href="../3_page_devblog/DevBlog.php" class="btn">Devblog</a>
            <a href="../4_page_lore/Lore.php" class="btn">Lore</a>
            <a href="../5_page_speedrun/SpeedRun.php" class="btn">SpeedRun</a>
            $adminButton
            $sBtnConnexion
            $sBtnDeconnexion
        </div>
    </nav> 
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

function getContenuAccueil($cle, $dbh){
    $sQuery = 'SELECT contenu FROM editor_page WHERE cle=?';
    $stmt = $dbh->prepare($sQuery);

    // On vérifie s'il y a un problème
    if($stmt->execute([$cle]))
    {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    return $row ? $row['contenu'] : "";

}

?>