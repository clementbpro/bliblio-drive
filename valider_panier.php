<?php
session_start();
require_once('connexion_bdd.php');

// Vérification de connexion
if (!isset($_SESSION['mel'])) {
    header("Location: index.php");
    exit();
}

$nbAjoutes = 0;

if (isset($_SESSION['panier']) && count($_SESSION['panier']) > 0) {
    $dateEmprunt = date('Y-m-d');

    // Requête préparée pour insérer chaque emprunt
    $stmt = $connexion->prepare("INSERT INTO emprunter (mel, nolivre, dateemprunt, dateretour) VALUES (:mel, :nolivre, :dateemprunt, NULL)");

    foreach ($_SESSION['panier'] as $nolivre => $description) {
        $stmt->bindValue(':mel', $_SESSION['mel'], PDO::PARAM_STR);
        $stmt->bindValue(':nolivre', (int)$nolivre, PDO::PARAM_INT);
        $stmt->bindValue(':dateemprunt', $dateEmprunt, PDO::PARAM_STR);
        $stmt->execute();
        $nbAjoutes++;
    }

    // On vide le panier une fois validé
    $_SESSION['panier'] = array();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation du panier - Biblio-Drive</title>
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

                <div class="text-center mt-5">
                    <?php if ($nbAjoutes > 0) { ?>
                        <div class="alert alert-success w-75 mx-auto">
                            <h4>Votre réservation est enregistrée !</h4>
                            <p><?php echo $nbAjoutes; ?> livre(s) ont été ajouté(s) à vos emprunts en cours.</p>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-info w-75 mx-auto">
                            <p>Aucun livre à valider (votre panier était vide).</p>
                        </div>
                    <?php } ?>

                    <a href="index.php" class="btn btn-primary mt-3">Retour à l'accueil</a>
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