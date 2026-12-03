<?php
$hote = "127.0.0.1";
$port = 8889;
$bd = "photoforyou2";
$login = "root";
$motDePasse ="root";
$erreur = null;

try
{
    $db = new PDO("mysql:host=$hote;port=$port;dbname=$bd;charset=utf8mb4", $login, $motDePasse);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (Exception $e)
{
     $error = "Erreur dans la connexion: ".$e->getMessage();
     echo "<div class='alert alert-danger'>$error</div>";
}

