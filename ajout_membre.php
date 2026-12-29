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

// Traitement du formulaire de création de membre
if (isset($_POST['btnCreerMembre'])) {
    $mel        = trim($_POST['mel']);
    $mdp        = $_POST['motdepasse'];
    $nom        = trim($_POST['nom']);
    $prenom     = trim($_POST['prenom']);
    $adresse    = trim($_POST['adresse']);
    $ville      = trim($_POST['ville']);
    $codepostal = (int)$_POST['codepostal'];
    $profil     = 'client';

    // Hachage sécurisé du mot de passe (méthode du cours : Argon2i)
    $mdpHash = password_hash($mdp, PASSWORD_ARGON2I);

    try {
        $stmt = $connexion->prepare("
            INSERT INTO utilisateur (mel, motdepasse, nom, prenom, adresse, ville, codepostal, profil)
            VALUES (:mel, :motdepasse, :nom, :prenom, :adresse, :ville, :codepostal, :profil)
        ");
        $stmt->bindValue(':mel', $mel, PDO::PARAM_STR);
        $stmt->bindValue(':motdepasse', $mdpHash, PDO::PARAM_STR);
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindValue(':adresse', $adresse, PDO::PARAM_STR);
        $stmt->bindValue(':ville', $ville, PDO::PARAM_STR);
        $stmt->bindValue(':codepostal', $codepostal, PDO::PARAM_INT);
        $stmt->bindValue(':profil', $profil, PDO::PARAM_STR);
        $stmt->execute();

        $message = "Le membre " . htmlspecialchars($prenom . " " . $nom) . " a bien été créé.";
        $typeMessage = "success";
    } catch (Exception $e) {
        $message = "Erreur : cette adresse mél existe peut-être déjà.";
        $typeMessage = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un membre - Biblio-Drive</title>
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
                    <h3 class="text-danger mb-3">Créer un membre</h3>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-<?php echo $typeMessage; ?>"><?php echo $message; ?></div>
                    <?php } ?>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="mel" class="form-label">Mél</label>
                            <input type="email" id="mel" name="mel" class="form-control"
                                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
                        </div>

                        <div class="mb-3">
                            <label for="motdepasse" class="form-label">Mot de passe</label>
                            <input type="password" id="motdepasse" name="motdepasse" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" id="nom" name="nom" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" id="prenom" name="prenom" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <input type="text" id="adresse" name="adresse" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="ville" class="form-label">Ville</label>
                            <input type="text" id="ville" name="ville" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="codepostal" class="form-label">Code Postal</label>
                            <input type="number" id="codepostal" name="codepostal" class="form-control" required>
                        </div>

                        <button type="submit" name="btnCreerMembre" class="btn btn-primary">Créer un membre</button>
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