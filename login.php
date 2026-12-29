<?php
// On démarre la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('connexion_bdd.php');

$erreur = "";

// Si l'utilisateur a cliqué sur le bouton Connexion
if (isset($_POST['btnConnexion'])) {
    $mel = trim($_POST['txtMel']);
    $mdp = $_POST['txtMdp'];

    // Requête préparée (évite les injections SQL)
    $stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE mel = :mel");
    $stmt->bindValue(':mel', $mel, PDO::PARAM_STR);
    $stmt->execute();
    $stmt->setFetchMode(PDO::FETCH_OBJ);

    $utilisateur = $stmt->fetch();

    // Vérification du mot de passe (hashé en Argon2i ou en clair pour les comptes de test)
    if ($utilisateur && (password_verify($mdp, $utilisateur->motdepasse) || $mdp == $utilisateur->motdepasse)) {
        $_SESSION['mel']        = $utilisateur->mel;
        $_SESSION['nom']        = $utilisateur->nom;
        $_SESSION['prenom']     = $utilisateur->prenom;
        $_SESSION['adresse']    = $utilisateur->adresse;
        $_SESSION['ville']      = $utilisateur->ville;
        $_SESSION['codepostal'] = $utilisateur->codepostal;
        $_SESSION['profil']     = $utilisateur->profil;

        // On crée le tableau panier vide s'il n'existe pas encore
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = array();
        }

       echo "<script>window.location.href = '" . htmlspecialchars($_SERVER['REQUEST_URI']) . "';</script>";
exit();
    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}
?>

<div class="container mt-3">
  <div class="border border-dark rounded p-3 text-center mx-auto" style="width: 250px;">

    <?php if (isset($_SESSION['mel'])) { ?>
      <!-- Affichage des coordonnées de l'utilisateur connecté -->
      <p><strong><?php echo htmlspecialchars($_SESSION['prenom'] . " " . $_SESSION['nom']); ?></strong></p>
      <p class="small"><?php echo htmlspecialchars($_SESSION['mel']); ?></p>
      <p class="mb-0"><?php echo htmlspecialchars($_SESSION['adresse']); ?></p>
      <p><?php echo htmlspecialchars($_SESSION['codepostal'] . " " . $_SESSION['ville']); ?></p>

      <?php if ($_SESSION['profil'] == 'admin') { ?>
        <!-- Liens réservés à l'administrateur -->
        <a href="ajout_livre.php" class="btn btn-warning btn-sm w-100 mb-2">Ajouter un livre</a>
        <a href="ajout_membre.php" class="btn btn-warning btn-sm w-100 mb-2">Créer un membre</a>
      <?php } ?>

      <a href="deconnexion.php" class="btn btn-danger btn-sm w-100">Se déconnecter</a>

    <?php } else { ?>
      <!-- Formulaire de connexion -->
      <h6>Se connecter</h6>

      <?php if ($erreur != "") { ?>
        <p class="text-danger small"><?php echo $erreur; ?></p>
      <?php } ?>

      <form method="post" action="">
        <label for="mel">Identifiant</label>
        <input type="email" id="mel" name="txtMel" class="form-control mb-2" required>
        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="txtMdp" class="form-control mb-2" required>
        <button type="submit" name="btnConnexion" class="btn btn-primary w-100">Connexion</button>
      </form>
    <?php } ?>

  </div>
</div>