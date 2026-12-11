<?php
    require 'connexion_bdd.php';

$select = $connexion->prepare("SELECT nolivre, titre, photo FROM livre ORDER BY dateajout DESC LIMIT 3");
$select->execute();
$livre = $select->fetchAll(PDO::FETCH_ASSOC);
?>
    <!-- Carrousel -->
<div id="dem    o" class="carousel slide"
     data-bs-ride="carousel"
     data-bs-interval="3000">

    <div class="carousel-inner">


    </div>

    <button class="carousel-control-prev" type="button"
            data-bs-target="#demo" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
            data-bs-target="#demo" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>