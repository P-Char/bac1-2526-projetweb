<?php
require_once('connectdb.php');
if(isset($_POST['login']) && isset($_POST['Pwd']))
{
    $login=$_POST['login'];
    $pwd=$_POST['Pwd'];
    $role='1'; 
    $query='INSERT INTO user ( Login, Password, Role) VALUES (:login ,:pwd, :role)';
    $stmt0=$dbh-> prepare ($query);

    $stmt0->bindParam(':login',$login);
    $stmt0->bindParam(':pwd',$pwd);
    $stmt0->bindParam(':role',$role);
    $stmt0->execute();
}
?>
<!Doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Inscription</title>
    </head>
    <body>
        <form method="Post" action="Inscription.php">
            Login :<input type="text" name="login" ><br>
            Password :<input type="password" name="Pwd">
            <input type="submit" value="Valider"> 

        </form>
    </body>
</html>