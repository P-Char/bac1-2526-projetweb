<?php
require_once('../0_connection_db/connectdb.php');
require_once('../7_fichier_fonction/fonction.php');

$body = "";
//Si le login n'existe pas déjà et que les deux mots de passe sont identiques, on ajoute l'utilisateur à la base de données
$message = "";
$messageType = "";

if(!empty($_POST['login']) && !empty($_POST['Pwd']) && !empty($_POST['Pwd2']))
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
    
    $query2 = 'SELECT ID, Login, Password, Role FROM user WHERE Login = :Login';
		$stmt1 = $dbh->prepare($query2);

		$stmt1->bindParam(':Login', $login);
		
		
		$CptAdd = 0;
		$CptDoublon = 0;
        
        if ($stmt1->execute()) 
        {
            while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) 
            {
                $CptDoublon++;
            }
        }
    

    if($CptDoublon == 0 && $pwd == $pwd2)
    {
        $stmt0->execute();
        $message = "Inscription réussie";
        $messageType = "success";
    }
    else
    {
        $message = "Login déjà utilisé !";
        $messageType = "error ";
    }
  }
    $body .= <<< EOT
      <div class="form-container">
          <h1>Inscription</h1>
          <p class="subtitle">Créez votre compte</p>
          <form method="Post" action="Inscription.php">
            <div class="form-group">
              <label for="login">Login</label>
              <input type="text" name="login" id="login" placeholder="Votre login">
            </div>
            <div class="form-group">
              <label for="Pwd">Password</label>
              <input type="password" name="Pwd" id="Pwd" placeholder="Votre mot de passe">
            </div>
            <div class="form-group">
              <label for="Pwd2">Confirmer le password</label>
              <input type="password" name="Pwd2" id="Pwd2" placeholder="Confirmez le mot de passe">
            </div>
            <input type="submit" value="Valider">
          </form>
        </div>
    EOT;
    
if(isset($message) && $message != "")
{
  $messageType === 'success' ? '✓' : '✗' ;
  $body .= <<< EOT
    <div class="popup <?= $messageType ?>">
      <span class="popup-icon">$messageType</span>
      $message
    </div>
  EOT;
}

creation_page("Inscription",$body, '<link rel="stylesheet" href="../css/inscription.css">');
