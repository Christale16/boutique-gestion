# Exigences produit

## Public et usage

Application en français destinée à la gestion quotidienne d’une boutique. Le projet doit pouvoir être installé et lancé sur Windows avec Laravel et MySQL.

## Fonctions

- Tableau de bord avec compteurs de produits, catégories, valeur du stock, ventes et alertes de stock bas.
- Gestion des produits : nom, référence, catégorie, quantités, seuil d’alerte, prix d’achat et prix de vente.
- Gestion des catégories.
- Gestion des ventes avec lignes de vente et décrémentation du stock.
- Historique des mouvements de stock.
- Onglet Notifications listant les produits dont le stock est inférieur ou égal au seuil configuré.
- Seuil d’alerte par produit, égal à 5 par défaut et modifiable.
- Badge de notifications non lues dans la navigation et présentation rouge des alertes.
- Toutes les lignes de produits dont le stock est au seuil ou en dessous sont colorées en rouge dans les vues de stock, afin que les alertes restent visibles même si l’onglet Notifications n’a pas été consulté.
- Utilisation de MySQL, configuration locale dans `.env`, migrations et jeu de données de démonstration.

## Installation Windows

Fournir les fichiers du projet Laravel, un `.env.example`, les commandes d’installation, de migration et de démarrage, ainsi qu’un paquet ZIP. Ne pas inclure de secrets réels ni de dépendances installées spécifiques à Linux.
