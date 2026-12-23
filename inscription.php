<?php require 'inc/app.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = post('nom'); $mail = strtolower(post('email')); $wa = numero_wa(post('whatsapp')); $mdp = (string)($_POST['mdp'] ?? '');
    if ($nom === '' || mb_strlen($nom) > 80 || !filter_var($mail, FILTER_VALIDATE_EMAIL)) $err = 'Nom ou e-mail invalide.';
    elseif (!$wa) $err = 'Numéro WhatsApp invalide.';
    elseif (strlen($mdp) < 8) $err = 'Le mot de passe doit avoir au moins 8 caractères.';
    elseif (q('SELECT 1 FROM users WHERE email = ?', [$mail])->fetch()) $err = 'Cet e-mail est déjà utilisé.';
    else {
        q('INSERT INTO users (nom, email, whatsapp, mot_de_passe) VALUES (?,?,?,?)', [$nom, $mail, $wa, password_hash($mdp, PASSWORD_DEFAULT)]);
        session_regenerate_id(true); $_SESSION['uid'] = db()->lastInsertId(); go('publier.php');
    }
}
entete('Inscription'); ?>
<form method="post" class="boite"><h1>Créer un compte</h1><?php if ($err) echo '<p class="erreur">' . e($err) . '</p>'; ?><?= champ_jeton() ?>
<label>Nom complet<input name="nom" required maxlength="80" value="<?= e(post('nom')) ?>"></label>
<label>E-mail<input type="email" name="email" required value="<?= e(post('email')) ?>"></label>
<label>Numéro WhatsApp (visible par les acheteurs)<input name="whatsapp" required placeholder="6XXXXXXXX" value="<?= e(post('whatsapp')) ?>"></label>
<label>Mot de passe<input type="password" name="mdp" required minlength="8"></label><button class="btn">S'inscrire</button></form>
<?php pied();
