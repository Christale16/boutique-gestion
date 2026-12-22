<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoutiqueManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    private function product(int $stock = 8, int $threshold = 5, float $price = 10): Product
    {
        $category = Category::create(['name' => 'Épicerie']);
        return Product::create([
            'category_id' => $category->id,
            'name' => 'Produit test',
            'reference' => 'TEST-001',
            'stock_quantity' => $stock,
            'low_stock_threshold' => $threshold,
            'purchase_price' => 4.25,
            'sale_price' => $price,
        ]);
    }

    public function test_dashboard_and_inventory_pages_render(): void
    {
        $this->product(stock: 5);
        $this->get('/')->assertOk()->assertSee('Vue d’ensemble')->assertSee('Produits à réapprovisionner');
        $this->get('/products')->assertOk()->assertSee('Produit test')->assertSee('Stock bas');
        $this->get('/notifications')->assertOk()->assertSee('Produit test')->assertSee('Notifications de stock bas');
    }

    public function test_threshold_is_inclusive_for_low_stock_notifications(): void
    {
        $this->product(stock: 5, threshold: 5);
        $this->assertDatabaseCount('products', 1);
        $this->get('/notifications')->assertOk()->assertSee('Produit test');
        $this->get('/products')->assertOk()->assertSee('low-row', false);
    }

    public function test_sale_is_saved_and_stock_is_decremented_atomically(): void
    {
        $product = $this->product(stock: 8, threshold: 5, price: 12.50);
        $response = $this->post('/sales', [
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
            'note' => 'Test caisse',
        ]);
        $sale = Sale::firstOrFail();
        $response->assertRedirect(route('sales.show', $sale));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 5]);
        $this->assertDatabaseHas('sale_items', ['sale_id' => $sale->id, 'quantity' => 3, 'line_total' => '37.50']);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'sale', 'quantity_change' => -3, 'quantity_after' => 5]);
    }

    public function test_sale_with_insufficient_stock_is_rejected_without_partial_changes(): void
    {
        $product = $this->product(stock: 1);
        $response = $this->from('/sales/create')->post('/sales', [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 1]);
    }
}
