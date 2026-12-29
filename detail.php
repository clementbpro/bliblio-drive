<?php
session_start();
require_once 'connexion_bdd.php';

$nolivre = isset($_GET['nolivre']) ? (int)$_GET['nolivre'] : 0;

// Récupération du livre et de son auteur (requête préparée)
$stmt = $connexion->prepare("
    SELECT l.nolivre, l.titre, l.isbn13, l.anneeparution, l.detail, l.photo,
           a.nom AS auteur_nom, a.prenom AS auteur_prenom
    FROM livre l
    INNER JOIN auteur a ON l.noauteur = a.noauteur
    WHERE l.nolivre = :nolivre
");
$stmt->execute([':nolivre' => $nolivre]);
$livre = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérification de la disponibilité (aucun emprunt en cours avec dateretour NULL)
$disponible = false;
if ($livre) {
    $stmtDispo = $connexion->prepare("
        SELECT COUNT(*) FROM emprunter
        WHERE nolivre = :nolivre AND dateretour IS NULL
    ");
    $stmtDispo->execute([':nolivre' => $nolivre]);
    $disponible = ($stmtDispo->fetchColumn() == 0);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $livre ? htmlspecialchars($livre['titre']) : 'Livre introuvable' ?> - Biblio-Drive</title>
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

                <?php if ($livre) : ?>
                    <div class="card p-4 mt-3">
                        <div class="row">
                            <div class="col-md-8">
                                <h2><?= htmlspecialchars($livre['titre']) ?></h2>
                                <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur_prenom'] . ' ' . $livre['auteur_nom']) ?></p>
                                <p><strong>ISBN13 :</strong> <?= htmlspecialchars($livre['isbn13']) ?></p>
                                <p><strong>Date de parution :</strong> <?= htmlspecialchars($livre['anneeparution']) ?></p>
                                <h5 class="text-danger mt-3">Résumé du livre</h5>
                                <p><?= nl2br(htmlspecialchars($livre['detail'])) ?></p>

                                <div class="mt-4 d-flex align-items-center gap-3">
                                    <?php if ($disponible) : ?>
                                        <span class="fw-bold text-success">Disponible</span>
                                        <?php if (isset($_SESSION['mel'])) : ?>
                                            <a href="panier.php?ajout=<?= $livre['nolivre'] ?>" class="btn btn-primary">
                                                Emprunter (ajout au panier)
                                            </a>
                                        <?php else : ?>
                                            <span class="text-danger">Pour pouvoir réserver vous devez posséder un compte et vous identifier.</span>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <span class="fw-bold text-danger">Indisponible (déjà emprunté)</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-4 text-center">
                                <p class="fw-bold mb-1"><?= htmlspecialchars($livre['auteur_prenom'] . ' ' . $livre['auteur_nom']) ?></p>
                                <p class="mb-2"><?= htmlspecialchars($livre['titre']) ?></p>
                                <img src="images/<?= htmlspecialchars($livre['photo']) ?>"
                                     alt="<?= htmlspecialchars($livre['titre']) ?>"
                                     class="img-fluid border border-dark"
                                     style="max-height: 320px; object-fit: contain;">
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="alert alert-danger mt-3">Ce livre n'existe pas.</div>
                <?php endif; ?>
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