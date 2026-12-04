<?php
$livres = [
    ["image" => "ravage.jpg", "titre" => "Nouveauté du jour"],
    ["image" => "Anna_Karenine.jpg", "titre" => "Nouveauté de la semaine"],
    ["image" => "1984.jpg", "titre" => "Nouveauté du mois"]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Ton code du carrousel ici -->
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
