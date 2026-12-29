<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}
$id = $_SESSION['id'];
$erreur = '';

$req = $pdo->prepare("SELECT * FROM membres WHERE id = ?");
$req->execute([$id]);
$membre = $req->fetch();

if (!$membre) {
    header('Location: logout.php');
    exit;
}

$nom = $membre['nom'];
$prenom = $membre['prenom'];
$email = $membre['email'];
$formation = $membre['formation_id'];
$formations = $pdo->query("SELECT * FROM formations")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $formation = $_POST['formation'];

    if ($nom === '' || $prenom === '') {
        $erreur = 'Le nom et le prénom sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Email incorrect.';
    } elseif (!in_array($formation, array_column($formations, 'id'))) {
        $erreur = 'Choisissez une formation.';
    } else {
        $req = $pdo->prepare("SELECT id FROM membres WHERE email = ? AND id != ?");
        $req->execute([$email, $id]);

        if ($req->fetch()) {
            $erreur = 'Cet email est déjà utilisé.';
        } else {
            $req = $pdo->prepare("UPDATE membres SET nom = ?, prenom = ?, email = ?, formation_id = ? WHERE id = ?");
            $req->execute([$nom, $prenom, $email, $formation, $id]);
            header('Location: profil.php?ok=1');
            exit;
        }
    }
}

$req = $pdo->prepare("SELECT MAX(date_connexion) FROM connexions WHERE membre_id = ?");
$req->execute([$id]);
$derniere = $req->fetchColumn();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon profil</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">
  <nav>
    <b>Espace Membre</b>
    <a href="profil.php" class="actif">Mon profil</a>
    <a href="logout.php">Se déconnecter</a>
  </nav>
  <main class="contenu">
    <h1>Mon profil</h1>
    <div class="bloc etroit">
      <?php if (isset($_GET['ok'])) { ?><p class="succes">Profil mis à jour.</p><?php } ?>
      <?php if ($erreur !== '') { ?><p class="erreur"><?= $erreur ?></p><?php } ?>

      <form method="post" action="profil.php">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

        <label for="formation">Formation</label>
        <select id="formation" name="formation" required>
          <?php foreach ($formations as $f) { ?>
            <option value="<?= $f['id'] ?>" <?= $f['id'] == $formation ? 'selected' : '' ?>>
              <?= htmlspecialchars($f['nom']) ?>
            </option>
          <?php } ?>
        </select>

        <?php if ($derniere) { ?>
          <p class="info">Dernière connexion : <?= date('d/m/Y à H:i', strtotime($derniere)) ?></p>
        <?php } ?>

        <button type="submit" class="bouton">Modifier</button>
      </form>
      <a href="supprimer.php" class="bouton danger secondaire">Supprimer mon compte</a>
    </div>
  </main>
</div>
</body>
</html>