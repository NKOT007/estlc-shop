<?php require 'inc/app.php';
$u = exiger_connexion();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = q('SELECT * FROM annonces WHERE id = ? AND user_id = ?', [(int)post('id'), $u['id']])->fetch();
    if ($a && post('action') === 'vendu') q('UPDATE annonces SET vendu = 1 - vendu WHERE id = ?', [$a['id']]);
    if ($a && post('action') === 'supprimer') {
        if ($a['photo']) @unlink(__DIR__ . '/uploads/' . basename($a['photo']));
        q('DELETE FROM annonces WHERE id = ?', [$a['id']]);
    }
    go('mes-annonces.php');
}
$liste = q('SELECT * FROM annonces WHERE user_id = ? ORDER BY id DESC', [$u['id']])->fetchAll();
entete('Mes annonces'); ?>
<h1>Mes annonces</h1><?php if (!$liste): ?><p class="info">Vous n'avez pas encore d'annonce. <a href="publier.php">Publier</a></p><?php endif ?>
<div class="grille"><?php foreach ($liste as $a): ?><div><?= carte($a) ?><form method="post" class="actions"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
<button name="action" value="vendu"><?= $a['vendu'] ? 'Remettre en vente' : 'Marquer vendu' ?></button>
<button name="action" value="supprimer" onclick="return confirm('Supprimer cette annonce ?')">Supprimer</button></form></div><?php endforeach ?></div>
<?php pied();
