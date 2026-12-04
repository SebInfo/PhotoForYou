<?php

if (session_status() === PHP_SESSION_NONE)
{
  ini_set('session.use_strict_mode', '1');
  ini_set('session.use_only_cookies', '1');
  $httpsActif = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
  session_set_cookie_params([
    'httponly' => true,
    'secure' => $httpsActif,
    'samesite' => 'Lax'
  ]);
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
