# Installation sur Windows

## Prérequis

Installez PHP 8.2 ou plus récent avec l’extension `pdo_mysql`, Composer 2 et MySQL 8.0 ou MariaDB 10.6+. Laragon est une option pratique qui fournit PHP, MySQL et un terminal Windows. Vérifiez les outils depuis PowerShell avec `php -v`, `composer --version` et `php -m | findstr pdo_mysql`.

## Créer la base MySQL

Dans MySQL Workbench ou le client MySQL, créez une base vide :

```sql
CREATE DATABASE boutique_gestion
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Créez un utilisateur MySQL dédié à l’application ou utilisez votre compte local. Conservez le nom, le mot de passe et le port MySQL sous la main.

## Installer et démarrer

Extrayez le ZIP, ouvrez PowerShell dans le dossier `boutique-gestion`, puis lancez :

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
```

Ouvrez `.env` dans un éditeur et renseignez `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD`. L’exemple utilise `127.0.0.1`, le port `3306` et la base `boutique_gestion`.

Créez les tables et chargez les données d’exemple :

```powershell
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Visitez ensuite `http://127.0.0.1:8000`. Les données d’exemple comprennent des produits avec stock normal et des produits au seuil, déjà visibles en rouge dans l’inventaire.

## Fonctions disponibles

Le menu comprend Vue d’ensemble, Produits, Catégories, Ventes, Mouvements et Notifications. Le seuil d’alerte est réglable pour chaque produit et vaut 5 par défaut. Un produit devient une alerte dès que son stock est inférieur ou égal au seuil. Une vente vérifie le stock et enregistre ses lignes, le total et les mouvements dans une transaction.

Pour réinitialiser volontairement toutes les données locales et recharger les exemples, la commande Laravel est `php artisan migrate:fresh --seed`. Elle supprime les tables de cette base avant de les recréer; vérifiez la base active avant de l’utiliser.
