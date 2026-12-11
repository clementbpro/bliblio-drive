<?php
// Connexion à la base de données
require_once('connexion_bdd.php');

// Récupération des 3 derniers livres ajoutés (requête préparée)
$stmt = $connexion->prepare("SELECT nolivre, titre, photo FROM livre ORDER BY dateajout DESC LIMIT 3");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$derniersLivres = $stmt->fetchAll();
?>

<h3 class="text-center text-success mt-4">Dernières acquisitions</h3>

<!-- Carrousel Bootstrap 5 (id="demo" pour correspondre à ton CSS) -->
<div id="demo" class="carousel slide" data-bs-ride="carousel">

    <!-- Indicateurs (les petits points en bas) -->
    <div class="carousel-indicators">
        <?php foreach ($derniersLivres as $index => $livre) : ?>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>"></button>
        <?php endforeach; ?>
    </div>

    <!-- Images du carrousel -->
    <div class="carousel-inner text-center">
        <?php foreach ($derniersLivres as $index => $livre) : ?>
            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <!-- Lien cliquable vers le détail du livre (utile pour UC2 !) -->
                <a href="detail.php?nolivre=<?= $livre->nolivre ?>">
                    <!-- Si tes images sont dans un dossier 'images/', remplace par src="images/<?= htmlspecialchars($livre->photo) ?>" -->
                    <img src="<?= htmlspecialchars($livre->photo) ?>" 
                         alt="<?= htmlspecialchars($livre->titre) ?>" 
                         class="d-block mx-auto" 
                         style="height: 350px; object-fit: contain;">
                </a>
                <div class="mt-2">
                    <h5><?= htmlspecialchars($livre->titre) ?></h5>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Boutons Gauche / Droite -->
    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
        <span class="visually-hidden">Précédent</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
        <span class="visually-hidden">Suivant</span>
    </button>
</div>