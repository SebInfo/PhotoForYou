<?php
$configurationLocale = require __DIR__ . '/../config/local.php';

try
{
    $db = new PDO(
        $configurationLocale['dsn'],
        $configurationLocale['utilisateur'],
        $configurationLocale['mot_de_passe'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}
catch (PDOException $e)
{
     error_log('Échec de connexion à la base PhotoForYou : ' . $e->getMessage());
     http_response_code(503);
     exit('Le service est temporairement indisponible.');
}

