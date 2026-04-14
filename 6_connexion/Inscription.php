<?php
<<<<<<< HEAD:Inscription.php
require_once('connectdb.php');
if(!empty($_POST['login']) && !empty($_POST['Pwd']))
=======
require_once "../0_connection_db/connectdb.php";
if(isset($_POST['login']) && isset($_POST['Pwd']))
>>>>>>> 3f9a7da4430165a8d1997b80ee436b406abe6cdf:6_connexion/Inscription.php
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
    //Si le login n'existe pas déjà et que les deux mots de passe sont identiques, on ajoute l'utilisateur à la base de données
    $message = "";
    $messageType = "";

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
?>

<!Doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Inscription</title>
    <style>
      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }
 
      body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f9859e, #a4468e);
        font-family: Arial, sans-serif;
      }
 
      .form-container {
        background: white;
        border-radius: 16px;
        padding: 2.5rem 2rem;
        width: 100%;
        max-width: 380px;
        box-shadow: 0 8px 32px rgba(164, 70, 142, 0.2);
      }
 
      h1 {
        text-align: center;
        color: #a4468e;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 0.4rem;
      }
 
      .subtitle {
        text-align: center;
        color: #aaa;
        font-size: 13px;
        margin-bottom: 1.8rem;
      }
 
      .form-group {
        margin-bottom: 1.2rem;
      }
 
      label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #a4468e;
        margin-bottom: 6px;
      }
 
      input[type="text"],
      input[type="password"] {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #f9859e;
        border-radius: 8px;
        font-size: 14px;
        color: #333;
        background: #fff9fb;
        outline: none;
        transition: border-color 0.2s;
      }
 
      input[type="text"]:focus,
      input[type="password"]:focus {
        border-color: #a4468e;
      }
 
      input[type="submit"] {
        width: 100%;
        padding: 12px;
        background: #4a90e2;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 0.8rem;
        transition: background 0.2s;
      }
 
      input[type="submit"]:hover {
        background: #357abd;
      }
 
      .popup {
        position: fixed;
        top: 24px;
        left: 50%;
        transform: translateX(-50%);
        padding: 14px 28px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideDown 0.4s ease, fadeOut 0.5s ease 3s forwards;
        z-index: 1000;
        white-space: nowrap;
      }
 
      .popup.success {
        background: #e6f9ef;
        color: #1a7a45;
        border: 1.5px solid #52c47a;
      }
 
      .popup.error {
        background: #fdecea;
        color: #b71c1c;
        border: 1.5px solid #e57373;
      }
 
      .popup-icon {
        font-size: 18px;
        font-weight: 700;
      }
 
      @keyframes slideDown {
        from { top: 0px; opacity: 0; }
        to   { top: 24px; opacity: 1; }
      }
 
      @keyframes fadeOut {
        from { opacity: 1; }
        to   { opacity: 0; visibility: hidden; }
      }
    </style>
  </head>
  <body>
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
 
   <?php if(isset($message) && $message != ""): ?>
    <div class="popup <?= $messageType ?>">
      <span class="popup-icon"><?= $messageType === 'success' ? '✓' : '✗' ?></span>
      <?= $message ?>
    </div>
    <?php endif; ?>
  </body>
</html>