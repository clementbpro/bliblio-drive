<?php
require_once 'connexion_bdd.php';
$stmt = $connexion->prepare("SELECT nolivre, titre, image FROM livre ORDER BY dateajout DESC LIMIT 3");
$stmt->execute();
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Carrousel -->
<div id="demo" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

    <div class="carousel-inner text-center">
        <?php foreach ($livres as $index => $livre) : ?>
            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="images/<?= htmlspecialchars($livre['image']) ?>" alt="<?= htmlspecialchars($livre['titre']) ?>" class="d-block mx-auto" style="height: 350px; object-fit: contain;">
            </div>
        <?php endforeach; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
    </button>
</div>