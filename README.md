# Gestion Boutique — Laravel + MySQL

Application de gestion de boutique réalisée avec Laravel 12 et MySQL. Elle comprend la gestion des produits et catégories, l’inventaire, les notifications de stock bas, l’historique des mouvements et l’enregistrement des ventes.

## Démarrage rapide

Les commandes d’installation Windows, la création de la base MySQL et le lancement local sont détaillés dans [INSTALLATION_WINDOWS.md](INSTALLATION_WINDOWS.md).

## Règle de stock bas

Chaque produit possède un seuil d’alerte réglable, à 5 unités par défaut. Une quantité inférieure ou égale au seuil apparaît en rouge dans les listes de stock et dans l’onglet Notifications. Les ventes mettent à jour le stock et l’historique dans une transaction.

Les exemples de données se chargent avec `php artisan migrate --seed`. N’utilisez `php artisan migrate:fresh --seed` qu’après avoir vérifié la base active : cette commande supprime puis recrée les tables.
