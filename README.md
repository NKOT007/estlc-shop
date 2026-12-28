# ESTLC-shop

> **Projet en pause**, pas en ligne.

> Projet réalisé avec l’aide d’une IA.


Petite place de marché entre étudiants : on publie un article, l'acheteur contacte le vendeur sur WhatsApp.
Projet personnel, sans lien officiel avec l'ESTLC.

## Fonctionnalités
Inscription et connexion, publication avec photo, recherche et catégories, contact WhatsApp,
gestion de ses annonces (vendu, supprimer), modération par un administrateur.

## Technologies
PHP 8.1+, MySQL (ou SQLite), HTML, CSS.

## Installation avec XAMPP
1. Copier le dossier `estlc-shop` dans `C:\xampp\htdocs\`.
2. Démarrer **Apache** et **MySQL**.
3. Ouvrir http://localhost/estlc-shop/ (la base et les tables se créent toutes seules).
4. Devenir administrateur : dans phpMyAdmin, exécuter sur la base `estlc_shop`
   `UPDATE users SET est_admin = 1 WHERE email = 'votre@email.com';`

## Mise en ligne (O2switch, cPanel)
1. Créer une base MySQL et un utilisateur avec tous les privilèges sur cette base.
2. Choisir PHP 8.1 ou plus.
3. Envoyer les fichiers, puis créer `config.local.php` sur le serveur :

```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nom_de_la_base');
define('DB_USER', 'utilisateur');
define('DB_PASS', 'mot_de_passe');
```
