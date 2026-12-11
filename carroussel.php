<?php
    require 'connexion_bdd.php';
    $select = $connexion_bdd.php->prepare("SELECT * FROMlivre where datelivre=:nom AND prenom=:prenom");
?>

    <!-- Carrousel -->
<div id="demo" class="carousel slide"
     data-bs-ride="carousel"
     data-bs-interval="3000">

    <div class="carousel-inner">

        <?php foreach ($livres as $index => $livre) { ?>

            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars($livre['image']) ?>"
                     alt="<?= htmlspecialchars($livre['titre']) ?>"
                     class="d-block mx-auto"
                     style="width:15%">
            </div>

        <?php } ?>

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
