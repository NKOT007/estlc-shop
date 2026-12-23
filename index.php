<?php require 'inc/app.php';
$mot = trim((string)($_GET['q'] ?? '')); $cat = (string)($_GET['cat'] ?? '');
$sql = 'SELECT * FROM annonces WHERE vendu = 0'; $p = [];
if ($mot !== '') { $sql .= ' AND (titre LIKE ? OR description LIKE ?)'; array_push($p, "%$mot%", "%$mot%"); }
if (in_array($cat, CATEGORIES, true)) { $sql .= ' AND categorie = ?'; $p[] = $cat; }
$liste = q($sql . ' ORDER BY id DESC LIMIT 60', $p)->fetchAll();
entete('Accueil'); ?>
<section class="hero"><h1>Achetez et vendez <span>entre étudiants</span></h1>
<p>Publiez ce que vous avez sous la main. L'acheteur vous écrit directement sur WhatsApp, sans intermédiaire.</p>
<form class="recherche"><input name="q" placeholder="Que cherchez-vous ?" value="<?= e($mot) ?>">
<select name="cat"><option value="">Toutes les catégories</option><?php foreach (CATEGORIES as $c): ?><option <?= $c === $cat ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach ?></select>
<button class="btn">Rechercher</button></form></section>
<div class="puces"><?php foreach (CATEGORIES as $c): ?><a href="?cat=<?= urlencode($c) ?>#annonces"><?= e($c) ?></a><?php endforeach ?></div>
<h2 id="annonces">Dernières annonces</h2>
<?php if (!$liste): ?><p class="info">Aucune annonce pour le moment. <a href="publier.php">Publiez la première.</a></p>
<?php else: ?><div class="grille"><?php foreach ($liste as $a) echo carte($a); ?></div><?php endif ?>
<h2>Comment ça marche ?</h2>
<div class="etapes"><div><b>1</b><h3>Inscrivez-vous</h3><p>Avec votre numéro WhatsApp.</p></div>
<div><b>2</b><h3>Publiez</h3><p>Une photo, un prix, une description.</p></div>
<div><b>3</b><h3>Concluez</h3><p>Discutez sur WhatsApp et payez en main propre.</p></div></div>
<h2>Questions fréquentes</h2>
<details><summary>Est-ce gratuit ?</summary><p>Oui, la publication et le contact sont gratuits.</p></details>
<details><summary>Le paiement se fait-il sur le site ?</summary><p>Non. Vendeur et acheteur s'arrangent directement.</p></details>
<?php pied();
