<?php
require_once __DIR__ . '/initialisation.inc.php';
?>

<!DOCTYPE html>
<html>
<head>
	<title>PhotoForYou</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Bootstrap 5.3.9 chargé depuis le CDN officiel -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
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
      include __DIR__ . '/menu.inc.php';
    ?>
  </header>
