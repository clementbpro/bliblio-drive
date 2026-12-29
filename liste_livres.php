<?php
session_start();
require_once 'connexion_bdd.php';

$recherche = isset($_GET['auteur']) ? trim($_GET['auteur']) : '';
$livres = [];

if ($recherche !== '') {
    $motCle = '%' . $recherche . '%';

    $stmt = $connexion->prepare("
        SELECT l.nolivre, l.titre, l.anneeparution, a.nom AS auteur_nom, a.prenom AS auteur_prenom
        FROM livre l
        INNER JOIN auteur a ON l.noauteur = a.noauteur
        WHERE a.nom LIKE :nom OR a.prenom LIKE :prenom
        ORDER BY l.anneeparution ASC
    ");
    $stmt->bindValue(':nom', $motCle, PDO::PARAM_STR);
    $stmt->bindValue(':prenom', $motCle, PDO::PARAM_STR);
    $stmt->execute();
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $livres = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche - Biblio-Drive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background-color: lightblue;">

    <div class="alert alert-warning text-center" role="alert">
        <h4>La bibliothèque de Moulinsart est fermée au public jusqu'à nouvel ordre. Mais il vous est possible de réserver et retirer vos livres via notre service Biblio Drive !</h4>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Colonne principale -->
            <div class="col-sm-9">
                <?php include 'navbar.php'; ?>

                <div class="mt-4 ms-2">
                    <?php if ($recherche === '') : ?>
                        <div class="alert alert-info">Veuillez saisir le nom d'un auteur dans la barre de recherche.</div>
                    <?php elseif (empty($livres)) : ?>
                        <div class="alert alert-warning">Aucun livre trouvé pour l'auteur « <?= htmlspecialchars($recherche) ?> ».</div>
                    <?php else : ?>
                        <h4 class="mb-3">Livres trouvés pour « <?= htmlspecialchars($recherche) ?> » :</h4>
                        <ul class="list-unstyled fs-5">
                            <?php foreach ($livres as $livre) { ?>
    <li class="mb-2">
        <a href="detail.php?nolivre=<?php echo (int)$livre->nolivre; ?>">
            <?php echo htmlspecialchars($livre->titre); ?> (<?php echo htmlspecialchars($livre->anneeparution); ?>)
        </a>
        <span class="text-muted fs-6">— <?php echo htmlspecialchars($livre->auteur_prenom . ' ' . $livre->auteur_nom); ?></span>
    </li>
<?php } ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Colonne de droite -->
            <div class="col-sm-3 text-center">
                <img src="Moulinsart.jpg" alt="Image Moulinsart" class="img-fluid border border-dark mb-3" style="max-width: 300px;">
                <?php include 'login.php'; ?>
            </div>
        </div>
    </div>

</body>
</html>