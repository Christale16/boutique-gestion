<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $boissons = Category::firstOrCreate(['name' => 'Boissons'], ['description' => 'Boissons chaudes et froides']);
        $epicerie = Category::firstOrCreate(['name' => 'Épicerie'], ['description' => 'Produits alimentaires et du quotidien']);
        $hygiene = Category::firstOrCreate(['name' => 'Hygiène'], ['description' => 'Soin et hygiène personnelle']);

        $samples = [
            ['category_id' => $boissons->id, 'name' => 'Café en grains', 'reference' => 'CAF-001', 'stock_quantity' => 3, 'low_stock_threshold' => 5, 'purchase_price' => 8.50, 'sale_price' => 12.90, 'description' => 'Exemple de produit sous le seuil.'],
            ['category_id' => $epicerie->id, 'name' => 'Miel de fleurs', 'reference' => 'EPI-014', 'stock_quantity' => 5, 'low_stock_threshold' => 5, 'purchase_price' => 4.20, 'sale_price' => 7.50, 'description' => 'Exemple de produit au seuil exact.'],
            ['category_id' => $hygiene->id, 'name' => 'Savon naturel', 'reference' => 'HYG-006', 'stock_quantity' => 18, 'low_stock_threshold' => 5, 'purchase_price' => 1.70, 'sale_price' => 3.90, 'description' => 'Exemple de produit avec stock normal.'],
            ['category_id' => $boissons->id, 'name' => 'Thé vert', 'reference' => 'CAF-002', 'stock_quantity' => 24, 'low_stock_threshold' => 5, 'purchase_price' => 3.10, 'sale_price' => 5.80, 'description' => 'Exemple de produit avec stock normal.'],
        ];

        foreach ($samples as $sample) {
            $product = Product::firstOrCreate(['reference' => $sample['reference']], $sample);
            if ($product->wasRecentlyCreated && $product->stock_quantity > 0) {
                $product->stockMovements()->create([
                    'type' => 'initial',
                    'quantity_change' => $product->stock_quantity,
                    'quantity_after' => $product->stock_quantity,
                    'note' => 'Stock initial de démonstration',
                ]);
            }
        }
    }
}
