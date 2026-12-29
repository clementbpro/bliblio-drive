<?php
require_once 'connexion_bdd.php';

$stmt = $connexion->prepare("SELECT nolivre, titre, photo FROM livre ORDER BY dateajout DESC LIMIT 3");
$stmt->execute();
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="demo" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

    <!-- Petits points en bas -->
    <div class="carousel-indicators">
        <?php foreach ($livres as $i => $livre) : ?>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"></button>
        <?php endforeach; ?>
    </div>

    <!-- Les 3 dernières acquisitions -->
    <div class="carousel-inner text-center">
        <?php foreach ($livres as $i => $livre) : ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <a href="detail.php?nolivre=<?= $livre['nolivre'] ?>">
                    <img src="images/<?= htmlspecialchars($livre['photo']) ?>"
                         alt="<?= htmlspecialchars($livre['titre']) ?>"
                         class="d-block mx-auto"
                         style="height: 350px; object-fit: contain;">
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Flèches gauche / droite -->
    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
    </button>

</div>