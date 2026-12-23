<?php
// Sur l'hébergeur : créer config.local.php (jamais envoyé sur GitHub)
if (is_file(__DIR__ . '/config.local.php')) require __DIR__ . '/config.local.php';
// Réglages XAMPP par défaut
defined('DB_DRIVER') || define('DB_DRIVER', getenv('DB_DRIVER') ?: 'mysql');   // 'mysql' ou 'sqlite'
defined('DB_HOST') || define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
defined('DB_NAME') || define('DB_NAME', getenv('DB_NAME') ?: 'estlc_shop');
defined('DB_USER') || define('DB_USER', getenv('DB_USER') ?: 'root');
defined('DB_PASS') || define('DB_PASS', getenv('DB_PASS') ?: '');
const CATEGORIES = ['Cours et livres', 'Électronique', 'Vêtements', 'Nourriture', 'Maison', 'Services', 'Autres'];
