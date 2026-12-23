<?php require 'inc/app.php';
$u = exiger_connexion(); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = post('titre'); $desc = post('description'); $prix = filter_var(post('prix'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100000000]]);
    $cat = post('categorie'); $nomPhoto = null; $f = $_FILES['photo'] ?? null;
    if ($titre === '' || mb_strlen($titre) > 100 || $desc === '' || mb_strlen($desc) > 2000 || $prix === false || !in_array($cat, CATEGORIES, true)) $err = 'Vérifiez les champs.';
    elseif ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $type = $f['error'] === UPLOAD_ERR_OK ? mime_content_type($f['tmp_name']) : '';
        if (!isset($types[$type]) || $f['size'] > 2 * 1024 * 1024) $err = 'Photo JPG, PNG ou WEBP de 2 Mo maximum.';
        else {
            $nomPhoto = bin2hex(random_bytes(16)) . '.' . $types[$type];
            if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $nomPhoto)) { $err = 'Envoi de la photo impossible.'; }
        }
    }
    if (!$err) {
        q('INSERT INTO annonces (user_id, titre, description, prix, categorie, photo) VALUES (?,?,?,?,?,?)', [$u['id'], $titre, $desc, $prix, $cat, $nomPhoto]);
        go('mes-annonces.php');
    }
}
entete('Vendre'); ?>
<form method="post" enctype="multipart/form-data" class="boite"><h1>Publier une annonce</h1><?php if ($err) echo '<p class="erreur">' . e($err) . '</p>'; ?><?= champ_jeton() ?>
<label>Titre<input name="titre" required maxlength="100" value="<?= e(post('titre')) ?>"></label>
<label>Catégorie<select name="categorie"><?php foreach (CATEGORIES as $c): ?><option <?= $c === post('categorie') ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach ?></select></label>
<label>Prix (FCFA)<input type="number" name="prix" min="0" required value="<?= e(post('prix')) ?>"></label>
<label>Description<textarea name="description" rows="5" required maxlength="2000"><?= e(post('description')) ?></textarea></label>
<label>Photo (2 Mo max)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
<button class="btn">Publier</button></form>
<?php pied();
