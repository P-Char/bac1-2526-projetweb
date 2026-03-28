<?php
require_once('configuration.inc.php');
$dsn="mysql:host={$host};dbname={$db}";
try
{
	$dbh = new PDO($dsn,$user,$password); //db handle
	$dbh->exec('SET NAMES utf8');
} 
catch(PDOException $e)
{
	die ('Erreur ! :' .$e -> getMessage());
}
?>
