<?php
require_once('connectdb.php');
if(isset($_POST['login']) && isset($_POST['Pwd']))
{
    //Récupération des données du formulaire + insertion dans la base de données
    $login=$_POST['login'];
    $pwd=$_POST['Pwd'];
    $role='1';
    $pwd2=$_POST['Pwd2']; 
    $query='INSERT INTO user ( Login, Password, Role) VALUES (:login ,:pwd, :role)';
    $stmt0=$dbh-> prepare ($query);

    $stmt0->bindParam(':login',$login);
    $stmt0->bindParam(':pwd',$pwd);
    $stmt0->bindParam(':role',$role);

    //Requête pour vérifier si le login existe déjà
    
    $query2 = 'SELECT ID, Login, Password, Role FROM user WHERE Login = :Login AND Password = :Password';//Requête pour vérifier si le login existe déjà
		$stmt1 = $dbh->prepare($query2);

		$stmt1->bindParam(':Login', $login);
		$stmt1->bindParam(':Password', $pwd);
		
		$CptAdd = 0;
		$CptDoublon = 0;
        
        if ($stmt1->execute()) 
        {
            while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) 
            {
                $CptDoublon++;
            }
        }
    //Si le login n'existe pas déjà et que les deux mots de passe sont identiques, on ajoute l'utilisateur à la base de données

    if($CptDoublon === 0 && $pwd == $pwd2)
    {
        $stmt0->execute();
        echo "Inscription réussie";
    }
    else
    {
        echo "Login déjà utilisé";
    }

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
            Password :<input type="password" name="Pwd"><br>
            Password :<input type="password" name="Pwd2">
            <input type="submit" value="Valider"> 

        </form>
    </body>
</html>