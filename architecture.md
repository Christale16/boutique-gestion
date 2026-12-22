# Architecture du projet

## Stack et structure

Application Laravel avec PHP, Blade et MySQL. Les routes Web servent des vues côté serveur. Les migrations définissent les tables et les seeders ajoutent un jeu de démonstration réinitialisable. La configuration de connexion est lue depuis `.env`; aucun secret n’est livré.

Les modules comprennent tableau de bord, produits, catégories, mouvements de stock, ventes et notifications. Une vente et ses lignes sont enregistrées dans une transaction MySQL; le stock est décrémenté au même moment. Les alertes sont dérivées des données persistées : quantité en stock inférieure ou égale au seuil individuel du produit. Le seuil par défaut est 5.

## Design

Styles envisagés : tableau d’administration blanc et cobalt (0,08) ; gestionnaire éditorial vert et crème (0,06) ; atelier sombre et orange (0,04). Style retenu : tableau d’administration blanc et cobalt.

**Mouvement :** tableau de gestion éditorial sobre, inspiré des outils de gestion modernes.

**Principes :** priorité aux chiffres utiles ; navigation latérale persistante ; actions de gestion faciles à repérer ; alertes rouges réservées aux stocks bas et erreurs.

**Couleurs :** fond gris très clair, surfaces blanches, bleu cobalt pour les actions et rouge net pour les stocks à réapprovisionner.

**Mise en page :** navigation latérale fixe et zone de travail large, avec tableau d’inventaire lisible, recherche et filtres en tête de page.

**Signatures :** compteur rouge de notifications dans la navigation ; badge rouge de stock bas ; cartes de synthèse avec grands chiffres.

**Interactions :** formulaires courts, validation affichée en français, confirmations avant suppression, actions principales visibles au-dessus du tableau.

**Animation :** transitions discrètes de couleur et d’élévation au survol, sans animation décorative dans les tableaux.

**Typographie :** Inter si disponible avec system-ui en repli; titres hiérarchisés, chiffres de synthèse en semi-gras.

**Identité :** outil de boutique pour suivre les produits et repérer immédiatement les réapprovisionnements. Personnalité : claire, précise, fiable.

**Voix :** consignes simples et concrètes. Exemple : « 3 produits à réapprovisionner » et « Enregistrer la vente ».

**Logo :** monogramme géométrique « B » formé de deux étagères stylisées, réalisé en CSS.

**Couleur de marque :** cobalt #2855D9.
