<?php require 'inc/app.php';
$a = q('SELECT a.*, u.nom, u.whatsapp FROM annonces a JOIN users u ON u.id = a.user_id WHERE a.id = ?', [(int)($_GET['id'] ?? 0)])->fetch();
if (!$a) { http_response_code(404); entete('Introuvable'); echo '<p class="info">Annonce introuvable.</p>'; pied(); exit; }
$msg = 'Bonjour, votre annonce « ' . $a['titre'] . ' » (' . fcfa((int)$a['prix']) . ') sur ESTLC-shop m\'intéresse. Est-elle disponible ?';
entete($a['titre']); ?>
<article class="fiche"><?= photo($a) ?><div><span class="badge"><?= e($a['categorie']) ?></span><h1><?= e($a['titre']) ?></h1>
<p class="prix"><?= fcfa((int)$a['prix']) ?></p><p><?= nl2br(e($a['description'])) ?></p><p>Vendeur : <b><?= e($a['nom']) ?></b></p>
<?php if ($a['vendu']): ?><p class="info">Cet article est vendu.</p>
<?php else: ?><a class="btn wa" target="_blank" rel="noopener" href="https://wa.me/<?= e($a['whatsapp']) ?>?text=<?= rawurlencode($msg) ?>">Contacter sur WhatsApp</a><?php endif ?>
</div></article>
<?php pied();
