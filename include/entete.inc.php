<?php
  // Gestion de la session
  if (!isset($_SESSION))
  {
    session_start();
  }
  if (!isset($_SESSION['login']))
  {
    $_SESSION['login'] = False;
  }
  if (!isset($_SESSION['habilitation']))
  {
    $_SESSION['habilitation'] = 'V';
  }

  require_once ('connection.inc.php');
  require_once ("mesFonctions.inc.php");

  // Pour le chargement automatique des classes
  function chargerClasse($classname)
  {
    require 'classes/'.$classname.'.class.php';
  }
  spl_autoload_register('chargerClasse');

  $manager = new UserManager($db);

  if (isset($_POST['deconnexion']))
  {
    session_unset ();
    session_destroy ();
    header('Location: index.php');
  }
?>

<!DOCTYPE html>
<html>
<head>
	<title>PhotoForYou</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Liaison au fichier css de Bootstrap -->
	<link href="./bootstrap/css/bootstrap.css" rel="stylesheet">
	<style>
		.carousel-item
		{
			width: 100%;
			height: auto;
			background-color:#5f666d;
			color:white;
		}
		.dropdown-submenu
		{
			position: relative;
		}
		.dropdown-submenu > .dropdown-menu
		{
			top: 0;
			left: 100%;
			margin-top: -0.25rem;
		}
		.dropdown-submenu > .dropdown-menu.show
		{
			display: block;
		}
		@media (max-width: 767px)
		{
			.dropdown-submenu > .dropdown-menu
			{
				position: static;
				margin-left: 1rem;
				border: 0;
			}
		}
	</style>
</head>
<body>
  <header>
    
    <?php 
      include("menu.inc.php"); 
    ?>
  </header>
