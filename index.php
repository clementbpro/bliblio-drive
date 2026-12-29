<?php
session_start();
?>
<html>
	<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<style>
<?php
    require 'connexion_bdd.php';;
?>
#demo .carousel-control-prev {
    left: 35%;
    width: 5%;
}

#demo .carousel-control-next {
    right: 35%;
    width: 5%;
}
</style>
    <title>Bliblio-Drive</title>
	</head>
	
<!-- Couleur de fond  -->
<body style="background-color: lightblue;">
</body>

<!-- Texte + Encadré orange -->
<div class="alert alert-warning text-center" role="alert">
<h4>La bibliothèque de Moulinsart est fermée au public jusqu'à nouvel ordre. Mais il vous est possible de réserver et retirer vos livres via notre service Bliblio Drive !</h4>
</div>


	<body>
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
<!-- Barre de recherche (include)(navbar) -->
<?php
include 'navbar.php';
?>
<!-- Texte au dessus du carroussel-->
<h1 class="text-center">Dernières aquisitions</h1>


					carroussel / résultat de la recherche / pages d'admin (ajout d'un livre)
<!-- Carroussel / résultat de la recherche / pages d'admin (ajout d'un livre) -->
<?php
include 'carroussel.php';
?>
					 
			</div>
			<div class="col-sm-3">


<!-- Image Blibliothèque -->
<img src="Moulinsart.jpg" alt="Image Moulinsart" width="300" height="200" border ="5">


<!-- Formulaire de connexion / profil connecté (include) -->
<?php include 'login.php'; ?>


			</div>
		</div>
	</div>
	</body>
</html>
	