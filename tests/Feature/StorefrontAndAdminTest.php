<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\StoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StoreSeeder::class);
    }

    public function test_homepage_and_20_categories_render(): void
    {
        $this->assertEquals(20, Category::topLevel()->count());

        $this->get('/')->assertStatus(200)->assertSee('Azyvoro');
        $this->get('/categories')->assertStatus(200)->assertSee('Electrical Wires & Cables')->assertSee('Solar Products');
        $this->get('/shop')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/privacy-policy')->assertStatus(200);
        $this->get('/terms-and-conditions')->assertStatus(200);
        $this->get('/return-policy')->assertStatus(200);
    }

    public function test_customer_can_add_to_cart_and_checkout(): void
    {
        $product = Product::firstOrFail();
        $initialStock = $product->stock_quantity;

        $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->get('/cart')->assertStatus(200)->assertSee($product->name);

        $response = $this->post('/checkout', [
            'customer_name' => 'Usman Tariq',
            'customer_email' => 'usman@example.com',
            'customer_phone' => '+92 300 1112233',
            'shipping_address' => 'Street 4, Gulberg III',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'payment_method' => 'cod',
        ]);

        $order = Order::where('customer_email', 'usman@example.com')->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.success', $order->order_number));

        $this->assertEquals($initialStock - 2, $product->fresh()->stock_quantity);

        $this->get('/track-order?order_number=' . $order->order_number)
            ->assertStatus(200)
            ->assertSee($order->order_number);
    }

    public function test_admin_panel_requires_admin_and_supports_crud(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $this->actingAs($customer)->get('/admin')->assertRedirect(route('login'));

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('Dashboard');

        $category = Category::topLevel()->firstOrFail();

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Test Industrial MCCB 100A',
            'sku' => 'AZV-TEST-100A',
            'regular_price' => 12500,
            'sale_price' => 11200,
            'stock_quantity' => 15,
            'unit' => 'Piece',
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['sku' => 'AZV-TEST-100A']);
    }
}
