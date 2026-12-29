<?php
try {
    $dns = 'mysql:host=localhost;dbname=biblio-drive;charset=utf8mb4';
    $utilisateur = 'root';
    $motDePasse = '';
    $connexion = new PDO($dns, $utilisateur, $motDePasse);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo "Connexion à MySQL impossible : ", $e->getMessage();
    die();
}
?>