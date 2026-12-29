<?php
session_start();
require 'config/db.php';
$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mdp = $_POST['mot_de_passe'];

    $req = $pdo->prepare("SELECT * FROM membres WHERE email = ?");
    $req->execute([$email]);
    $membre = $req->fetch();

    if ($membre && password_verify($mdp, $membre['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $membre['id'];

        $req = $pdo->prepare("INSERT INTO connexions (membre_id) VALUES (?)");
        $req->execute([$membre['id']]);

        header('Location: profil.php');
        exit;
    } else {
        $erreur = 'Email ou mot de passe incorrect.';
    }
}
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Se connecter | Espace Membre</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="auth">
      <main class="carte">
        <h1>Se connecter</h1>

        <?php if ($erreur !== '') { ?>
          <p class="erreur"><?= $erreur ?></p>
        <?php } ?>

        <form method="post">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required />

          <label for="mot_de_passe">Mot de passe</label>
          <input type="password" id="mot_de_passe" name="mot_de_passe" required />

          <button type="submit" class="bouton">Se connecter</button>
        </form>
        <p class="lien">Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
      </main>
    </div>
  </body>
</html>