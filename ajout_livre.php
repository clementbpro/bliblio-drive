<?php
session_start();
require_once('connexion_bdd.php');

// Vérification : page réservée à l'administrateur
if (!isset($_SESSION['mel']) || $_SESSION['profil'] != 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";
$typeMessage = "";

// Traitement du formulaire d'ajout de livre
if (isset($_POST['btnAjouterLivre'])) {$noauteur      = (int)$_POST['noauteur'];$titre         = trim($_POST['titre']);$isbn13        = trim($_POST['isbn13']);$anneeparution = (int)$_POST['anneeparution'];$detail        = trim($_POST['detail']);$photo         = trim($_POST['photo']);$dateajout     = date('Y-m-d'); // Date du jour automatique

    try {
        $stmt =$connexion->prepare("
            INSERT INTO livre (noauteur, titre, isbn13, anneeparution, detail, dateajout, photo)
            VALUES (:noauteur, :titre, :isbn13, :anneeparution, :detail, :dateajout, :photo)
        ");
        $stmt->bindValue(':noauteur', $noauteur, PDO::PARAM_INT);$stmt->bindValue(':titre', $titre, PDO::PARAM_STR);$stmt->bindValue(':isbn13', $isbn13, PDO::PARAM_STR);$stmt->bindValue(':anneeparution', $anneeparution, PDO::PARAM_INT);$stmt->bindValue(':detail', $detail, PDO::PARAM_STR);$stmt->bindValue(':dateajout', $dateajout, PDO::PARAM_STR);$stmt->bindValue(':photo', $photo, PDO::PARAM_STR);$stmt->execute();

        $message = "Le livre « " . htmlspecialchars($titre) . " » a bien été ajouté.";
        $typeMessage = "success";
    } catch (Exception $e) {$message = "Erreur lors de l'ajout du livre.";
        $typeMessage = "danger";
    }
}

// Récupération de la liste des auteurs pour le <select>
$selectAuteurs =$connexion->query("SELECT noauteur, nom, prenom FROM auteur ORDER BY nom ASC");
$selectAuteurs->setFetchMode(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre - Biblio-Drive</title>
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

                <div class="card p-4 mt-3 w-75 mx-auto">
                    <h3 class="text-danger mb-3">Ajouter un livre</h3>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-<?php echo $typeMessage; ?>"><?php echo $message; ?></div>
                    <?php } ?>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="noauteur" class="form-label">Auteur</label>
                            <select name="noauteur" id="noauteur" class="form-select" required>
                                <option value="">-- Choisir un auteur --</option>
                                <?php while ($auteur =$selectAuteurs->fetch()) { ?>
                                    <option value="<?php echo $auteur->noauteur; ?>">
                                        <?php echo htmlspecialchars($auteur->nom . " " . $auteur->prenom); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre</label>
                            <input type="text" id="titre" name="titre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="isbn13" class="form-label">ISBN13 (13 chiffres)</label>
                            <input type="text" id="isbn13" name="isbn13" class="form-control" maxlength="13" required>
                        </div>

                        <div class="mb-3">
                            <label for="anneeparution" class="form-label">Année de parution</label>
                            <input type="number" id="anneeparution" name="anneeparution" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="detail" class="form-label">Résumé</label>
                            <textarea id="detail" name="detail" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Image (nom du fichier dans /images)</label>
                            <input type="text" id="photo" name="photo" class="form-control" placeholder="ex : couverture.jpg" required>
                        </div>

                        <button type="submit" name="btnAjouterLivre" class="btn btn-primary">Ajouter un livre</button>
                    </form>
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