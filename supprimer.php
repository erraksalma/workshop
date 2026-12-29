<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $req = $pdo->prepare("DELETE FROM membres WHERE id = ?");
    $req->execute([$_SESSION['id']]);
    $_SESSION = [];
    session_destroy();
    header('Location: register.php');
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Supprimer mon compte</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth">
  <main class="carte">
    <h1>Supprimer mon compte ?</h1>
    <p>Votre profil et votre historique seront supprimés. Cette action est définitive.</p>
    <form method="post">
      <button type="submit" class="bouton danger">Oui, supprimer</button>
    </form>
    <a href="profil.php" class="bouton secondaire">Annuler</a>
  </main>
</div>
</body>
</html>