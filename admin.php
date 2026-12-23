<?php require 'inc/app.php';
$u = exiger_connexion();
if (!$u['est_admin']) { http_response_code(403); exit('Accès réservé.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = q('SELECT * FROM annonces WHERE id = ?', [(int)post('id')])->fetch();
    if ($a) { if ($a['photo']) @unlink(__DIR__ . '/uploads/' . basename($a['photo'])); q('DELETE FROM annonces WHERE id = ?', [$a['id']]); }
    go('admin.php');
}
$liste = q('SELECT a.id, a.titre, u.nom, u.email FROM annonces a JOIN users u ON u.id = a.user_id ORDER BY a.id DESC')->fetchAll();
entete('Administration'); ?>
<h1>Modération</h1><table><tr><th>Annonce</th><th>Vendeur</th><th></th></tr>
<?php foreach ($liste as $a): ?><tr><td><a href="article.php?id=<?= (int)$a['id'] ?>"><?= e($a['titre']) ?></a></td><td><?= e($a['nom']) ?><br><small><?= e($a['email']) ?></small></td>
<td><form method="post"><?= champ_jeton() ?><button name="id" value="<?= (int)$a['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</button></form></td></tr><?php endforeach ?></table>
<?php pied();
