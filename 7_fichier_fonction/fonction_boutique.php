<?php
require_once "../0_connection_db/connectdb.php";

// ajouter des articles dans la DB
function ajouter_article($dbh, $type, $nom, $description, $prix, $image, $quantite)
{
    $sQuery = "INSERT INTO produits (type, nom, description, prix, image, quantite) VALUES (:type, :nom, :description, :prix, :image, :quantite)";
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':type',$type,PDO::PARAM_STR);
    $stmt->bindParam(':nom',$nom,PDO::PARAM_STR);
    $stmt->bindParam(':description',$description,PDO::PARAM_STR);
    $stmt->bindParam(':prix',$prix,PDO::PARAM_INT);
    $stmt->bindParam(':image',$image,PDO::PARAM_STR);
    $stmt->bindParam(':quantite',$quantite,PDO::PARAM_INT);
    $stmt->execute();
}

// appelle tout les articles
function boutique($dbh)
{
    $sQuery = 'SELECT id, type, nom, description, prix, image, quantite FROM produits';
    $stmt = $dbh->prepare($sQuery);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

// appelle toute les infos de l'article selon son id
function prod_by_ID($dbh,$id)
{
    $sQuery = 'SELECT id, type, nom, description, prix, image, quantite FROM produits WHERE id=:id';
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':id',$id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// retire l'article de la DB
function perd_stock($dbh,$id)
{
    $sQuery = "UPDATE produits SET quantite = quantite - 1 WHERE id = :id AND quantite > 0";
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':id',$id);
    $stmt->execute();

    return $stmt->rowCount();
}

// renvoie l'article dans la DB stock
function rajouter_stock($dbh,$id)
{
    $sQuery = "UPDATE produits SET quantite = quantite + 1 WHERE id = :id AND quantite >= 0";
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':id',$id);
    $stmt->execute();

    return $stmt->rowCount();
}

// demande la quantite d'un article selon son id
function stock_prod($dbh, $id)
{
    $sQuery ='SELECT quantite FROM produits WHERE id=:id';
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':id',$id,PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
     
    return $row['quantite'];
}

// ajoute les infos de l'acheteur dans une table
function acheteur($dbh,$nom,$prenom,$mail,$adresse)
{
    $sQuery = "INSERT INTO acheteurs (nom, prenom, mail, adresse) VALUES (:nom, :prenom, :mail, :adresse)";
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':nom',$nom,PDO::PARAM_STR);
    $stmt->bindParam(':prenom',$prenom,PDO::PARAM_STR);
    $stmt->bindParam(':mail',$mail,PDO::PARAM_STR);
    $stmt->bindParam(':adresse',$adresse,PDO::PARAM_STR);
    $stmt->execute();
}   

// vider le panier sans changer la quantité de la DB
function panier_vendu()
{
    if(isset($_SESSION['panier']))
    {
        unset($_SESSION['panier']);
    }    
}

// check le role de la personne qui est connecté
function role($dbh, $Login)
{
    $sQuery = 'SELECT role FROM user WHERE Login=:Login';
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':Login',$Login,PDO::PARAM_STR);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $result ? $result['role'] : null; 
}

// supprimer un article selon son id (ADMIN)
function delete_article($dbh, $id)
{
    $sQuery = 'DELETE FROM `produits` WHERE id=:id';
    $stmt = $dbh->prepare($sQuery);
    $stmt->bindParam(':id',$id,PDO::PARAM_INT);
    $stmt->execute();
}
