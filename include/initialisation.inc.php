<?php

if (session_status() === PHP_SESSION_NONE)
{
  session_start();
}

if (!isset($_SESSION['login']))
{
  $_SESSION['login'] = false;
}

if (!isset($_SESSION['habilitation']))
{
  $_SESSION['habilitation'] = 'V';
}

require_once __DIR__ . '/connection.inc.php';
require_once __DIR__ . '/mesFonctions.inc.php';

spl_autoload_register(function (string $nomClasse): void {
  require __DIR__ . '/../classes/' . $nomClasse . '.class.php';
});

$manager = new UserManager($db);

if (isset($_POST['deconnexion']))
{
  session_unset();
  session_destroy();
  header('Location: index.php');
  exit;
}
