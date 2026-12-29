<?php
require 'config/db.php';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mdp = $_POST['mot_de_passe'];
    $formation = $_POST['formation'];

    if ($nom === '' || $prenom === '' || $formation === '') {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Email incorrect.';
    } elseif (strlen($mdp) < 8) {
        $erreur = 'Mot de passe : 8 caractères minimum.';
    } else {
        $req = $pdo->prepare("SELECT id FROM membres WHERE email = ?");
        $req->execute([$email]);

        if ($req->fetch()) {
            $erreur = 'Cet email est déjà utilisé.';
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $req = $pdo->prepare("INSERT INTO membres (nom, prenom, email, mot_de_passe, formation_id) VALUES (?, ?, ?, ?, ?)");
            $req->execute([$nom, $prenom, $email, $hash, $formation]);
            header('Location: login.php');
            exit;
        }
    }
}

$formations = $pdo->query("SELECT * FROM formations")->fetchAll();
?>




<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Créer un compte | Espace Membre</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="auth">
      <main class="carte">
        <h1>Créer un compte</h1>
        <?php if ($erreur !== '') { ?>
       <p class="erreur"><?= $erreur ?></p>
       <?php } ?>

        <form method="post">
          <div class="deux">
            <div>
              <label for="nom">Nom</label>
              <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required />
            </div>
            <div>
              <label for="prenom">Prénom</label>
              <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"  required />
            </div>
          </div>

          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required />

          <label for="mot_de_passe">Mot de passe</label>
          <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required />

          <label for="formation">Formation</label>
          <select id="formation" name="formation" required>
  <option value="">Choisir une formation</option>
  <?php foreach ($formations as $f) { ?>
    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
  <?php } ?>
</select>

          <button type="submit" class="bouton">S'inscrire</button>
        </form>
        <p class="lien">Déjà membre ? <a href="login.php">Se connecter</a></p>
      </main>
    </div>
  </body>
</html>
