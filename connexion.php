<?php require 'inc/app.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM users WHERE email = ?', [strtolower(post('email'))])->fetch();
    if ($u && password_verify((string)($_POST['mdp'] ?? ''), $u['mot_de_passe'])) {
        session_regenerate_id(true); $_SESSION['uid'] = $u['id']; go('mes-annonces.php');
    }
    sleep(1); $err = 'E-mail ou mot de passe incorrect.';
}
entete('Connexion'); ?>
<form method="post" class="boite"><h1>Connexion</h1><?php if ($err) echo '<p class="erreur">' . e($err) . '</p>'; ?><?= champ_jeton() ?>
<label>E-mail<input type="email" name="email" required></label><label>Mot de passe<input type="password" name="mdp" required></label>
<button class="btn">Se connecter</button></form>
<?php pied();
