<?php
require __DIR__ . '/../config.php';
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    if (DB_DRIVER === 'sqlite') {
        $pdo = new PDO('sqlite:' . __DIR__ . '/base.sqlite', null, null, $opt);
        $id = 'INTEGER PRIMARY KEY AUTOINCREMENT';
    } else {
        $srv = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS, $opt);
        $srv->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4');
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, $opt);
        $id = 'INT AUTO_INCREMENT PRIMARY KEY';
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (id $id, nom VARCHAR(80) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
        whatsapp VARCHAR(20) NOT NULL, mot_de_passe VARCHAR(255) NOT NULL, est_admin INT NOT NULL DEFAULT 0)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS annonces (id $id, user_id INT NOT NULL, titre VARCHAR(100) NOT NULL,
        description TEXT NOT NULL, prix INT NOT NULL, categorie VARCHAR(40) NOT NULL, photo VARCHAR(80),
        vendu INT NOT NULL DEFAULT 0, cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function post(string $k): string { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function go(string $u): never { header("Location: $u"); exit; }
function user(): ?array {
    if (empty($_SESSION['uid'])) return null;
    return q('SELECT * FROM users WHERE id = ?', [$_SESSION['uid']])->fetch() ?: null;
}
function exiger_connexion(): array { return user() ?? go('connexion.php'); }
function jeton(): string { return $_SESSION['jeton'] ??= bin2hex(random_bytes(32)); }
function champ_jeton(): string { return '<input type="hidden" name="jeton" value="' . jeton() . '">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(jeton(), post('jeton'))) {
    http_response_code(400); exit('Formulaire expiré ou fichier trop lourd. Revenez en arrière et rechargez la page.');
}
/** Transforme un numéro camerounais en format international */
function numero_wa(string $n): ?string {
    $n = preg_replace('/\D/', '', $n);
    if (preg_match('/^6\d{8}$/', $n)) $n = '237' . $n;
    return preg_match('/^\d{10,15}$/', $n) ? $n : null;
}
function fcfa(int $p): string { return number_format($p, 0, ',', ' ') . ' FCFA'; }
function photo(array $a): string {
    return $a['photo'] ? '<img src="uploads/' . e($a['photo']) . '" alt="' . e($a['titre']) . '">' : '<div class="vide">Pas de photo</div>';
}
function carte(array $a): string {
    return '<a class="carte" href="article.php?id=' . (int)$a['id'] . '">' . photo($a) . '<div><span class="badge">' . e($a['categorie'])
        . '</span><h3>' . e($a['titre']) . '</h3><strong>' . fcfa((int)$a['prix']) . '</strong>' . ($a['vendu'] ? ' <em>Vendu</em>' : '') . '</div></a>';
}
function entete(string $titre): void {
    $u = user(); ?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($titre) ?> · ESTLC-shop</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body>
<header><nav><a class="logo" href="index.php">ESTLC<span>-shop</span></a><div>
<a href="index.php#annonces">Annonces</a>
<?php if ($u): ?><a href="mes-annonces.php">Mes annonces</a><?php if ($u['est_admin']): ?><a href="admin.php">Admin</a><?php endif; ?>
<form method="post" action="deconnexion.php"><?= champ_jeton() ?><button class="lien">Déconnexion</button></form>
<a class="btn" href="publier.php">Vendre</a>
<?php else: ?><a href="connexion.php">Connexion</a><a class="btn" href="inscription.php">S'inscrire</a><?php endif; ?>
</div></nav></header><main>
<?php }
function pied(): void { ?>
</main><footer><div><b>ESTLC-shop</b><p>La place de marché entre étudiants.</p></div>
<div><b>Conseils</b><p>Rencontrez-vous dans un lieu public du campus. Vérifiez l'article avant de payer.</p></div></footer></body></html>
<?php }
