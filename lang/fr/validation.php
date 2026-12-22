<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être du texte.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'min' => [
        'numeric' => 'Le champ :attribute doit être au moins égal à :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
        'array' => 'Le champ :attribute doit contenir au moins :min éléments.',
    ],
    'max' => [
        'numeric' => 'Le champ :attribute ne peut pas dépasser :max.',
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
        'array' => 'Le champ :attribute ne peut pas contenir plus de :max éléments.',
    ],
    'unique' => 'Cette valeur est déjà utilisée pour :attribute.',
    'exists' => 'La valeur sélectionnée pour :attribute est invalide.',
    'distinct' => 'Le champ :attribute contient une valeur en double.',
    'array' => 'Le champ :attribute doit être une liste.',
    'attributes' => [
        'name' => 'nom', 'reference' => 'référence', 'category_id' => 'catégorie',
        'stock_quantity' => 'quantité en stock', 'low_stock_threshold' => 'seuil d’alerte',
        'purchase_price' => 'prix d’achat', 'sale_price' => 'prix de vente',
        'items' => 'articles de la vente', 'items.*.product_id' => 'produit',
        'items.*.quantity' => 'quantité vendue',
    ],
];
