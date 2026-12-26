<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductOptionsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_dropdown_follows_the_product_list_and_remembers_typed_names(): void
    {
        $this->get('/admin/product-options')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->staff()->create());
        $this->getJson('/admin/product-options')->assertOk()->assertJsonCount(7, 'products')->assertJsonCount(0, 'used');

        $product = Product::first()->replicate()->fill(['name' => 'Arm Sleeve', 'slug' => 'arm-sleeve', 'packing' => '200 pcs / box']);
        $product->save();
        $this->getJson('/admin/product-options')->assertJsonFragment(['name' => 'Arm Sleeve', 'pack' => '200']);

        $item = fn ($name) => ['description' => $name, 'pack' => '100', 'qty' => 1, 'price' => 1];
        $this->post('/admin/invoices', ['issued_on' => '2026-12-26', 'customer_name' => 'A', 'currency' => 'LKR', 'vat_rate' => 18,
            'items' => [$item('Poly Seal Bag'), $item('poly seal bag'), $item('arm sleeve')]])->assertSessionHasNoErrors();
        $this->getJson('/admin/product-options')->assertJsonPath('used', [['name' => 'Poly Seal Bag', 'pack' => '100']]);
        $this->assertSame(8, Product::count());
    }
}
