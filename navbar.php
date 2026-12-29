<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
  <div class="container-fluid">

    <a class="navbar-brand" href="index.php">Biblio-Drive</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse align-items-center" id="mynavbar">

      <form class="d-flex align-items-center ms-2 flex-grow-1" method="get" action="liste_livres.php">
        <input class="form-control me-2"
               type="text"
               name="auteur"
               placeholder="Rechercher dans le catalogue (saisie du nom de l'auteur)"
               value="<?= isset($_GET['auteur']) ? htmlspecialchars($_GET['auteur']) : '' ?>"
               required>
        <button class="btn btn-outline-light me-2" type="submit">Rechercher</button>
      </form>

      <a href="panier.php" class="btn btn-primary">
        Panier<?= !empty($_SESSION['panier']) ? ' (' . count($_SESSION['panier']) . ')' : '' ?>
      </a>

    </div>
  </div>
</nav>