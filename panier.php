<?php
session_start();
require_once('connexion_bdd.php');

// Si l'utilisateur n'est pas connecté, on le renvoie vers l'accueil
if (!isset($_SESSION['mel'])) {
    header("Location: index.php");
    exit();
}

// On crée le panier s'il n'existe pas encore
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = array();
}

$message = "";

// 1. Suppression (annulation) d'un livre dans le panier via l'URL
if (isset($_GET['suppr'])) {
    $numSuppr = (int)$_GET['suppr'];
    if (isset($_SESSION['panier'][$numSuppr])) {
        unset($_SESSION['panier'][$numSuppr]);
    }
    header("Location: panier.php");
    exit();
}

// 2. Compter les emprunts en cours de l'utilisateur (dateretour IS NULL)
$stmtNb = $connexion->prepare("SELECT COUNT(*) AS nb FROM emprunter WHERE mel = :mel AND dateretour IS NULL");
$stmtNb->bindValue(':mel', $_SESSION['mel'], PDO::PARAM_STR);
$stmtNb->execute();
$stmtNb->setFetchMode(PDO::FETCH_OBJ);
$resNb = $stmtNb->fetch();
$nbEmpruntsEnCours = $resNb->nb;

// 3. Ajout d'un livre dans le panier via l'URL (?ajout=nolivre)
if (isset($_GET['ajout'])) {
    $numAjout = (int)$_GET['ajout'];

    // Vérifier qu'on ne dépasse pas 5 emprunts (en cours + déjà dans le panier)
    $totalPrevu = $nbEmpruntsEnCours + count($_SESSION['panier']);

    if (isset($_SESSION['panier'][$numAjout])) {
        $message = "Ce livre est déjà dans votre panier.";
    } elseif ($totalPrevu >= 5) {
        $message = "Impossible d'ajouter ce livre : vous avez atteint la limite de 5 emprunts maximum.";
    } else {
        // Récupérer les infos du livre pour construire la valeur du tableau associatif
        $stmtLivre = $connexion->prepare("
            SELECT l.titre, l.anneeparution, a.nom, a.prenom
            FROM livre l
            INNER JOIN auteur a ON l.noauteur = a.noauteur
            WHERE l.nolivre = :nolivre
        ");
        $stmtLivre->bindValue(':nolivre', $numAjout, PDO::PARAM_INT);
        $stmtLivre->execute();
        $stmtLivre->setFetchMode(PDO::FETCH_OBJ);
        $livre = $stmtLivre->fetch();

        if ($livre) {
            // Exemple du cours : "René Barjavel - Le voyageur imprudent (1944)"
            $_SESSION['panier'][$numAjout] = $livre->prenom . " " . $livre->nom . " - " . $livre->titre . " (" . $livre->anneeparution . ")";
        }
    }
}

// Calcul du nombre de réservations encore possibles
$nbRestant = 5 - $nbEmpruntsEnCours - count($_SESSION['panier']);
if ($nbRestant < 0) {
    $nbRestant = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre panier - Biblio-Drive</title>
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

                <div class="text-center mt-4">
                    <h2 class="text-success">Votre panier</h2>
                    <p class="text-primary">
                        (encore <?php echo $nbRestant; ?> réservation(s) possible(s), <?php echo $nbEmpruntsEnCours; ?> emprunt(s) en cours)
                    </p>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger w-75 mx-auto"><?php echo htmlspecialchars($message); ?></div>
                    <?php } ?>

                    <?php if (count($_SESSION['panier']) == 0) { ?>
                        <p class="mt-4">Votre panier est vide.</p>
                    <?php } else { ?>
                        <div class="w-75 mx-auto mt-4 text-start">
                            <?php foreach ($_SESSION['panier'] as $nolivre => $description) { ?>
                                <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded border">
                                    <span><?php echo htmlspecialchars($description); ?></span>
                                    <a href="panier.php?suppr=<?php echo (int)$nolivre; ?>" class="btn btn-outline-danger btn-sm">Annuler</a>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="mt-4">
                            <a href="valider_panier.php" class="btn btn-success">Valider le panier</a>
                        </div>
                    <?php } ?>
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