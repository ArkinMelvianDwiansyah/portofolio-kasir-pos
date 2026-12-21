<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Shift;
use App\Models\Store;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RetailPosFlowTest extends TestCase
{
    use RefreshDatabase;

    protected Store $store;
    protected User $owner;
    protected User $kasir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->store = Store::create([
            'name' => 'Toko Retail Nusa Indah',
            'address' => 'Jl. Pahlawan No. 123',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        foreach (['Owner', 'Admin Toko', 'Kasir'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $this->owner = User::factory()->create([
            'store_id' => $this->store->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $this->owner->assignRole('Owner');

        $this->kasir = User::factory()->create([
            'store_id' => $this->store->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $this->kasir->assignRole('Kasir');

        Shift::create([
            'user_id' => $this->kasir->id,
            'store_id' => $this->store->id,
            'started_at' => now(),
            'opening_balance' => 0,
        ]);
    }

    public function test_pure_retail_views_render_without_multi_theme_or_fnb_artifacts(): void
    {
        $this->assertFalse(Route::has('theme.switch'));
        $this->assertTrue(Route::has('products.labels'));

        $this->get(route('login'))
            ->assertStatus(200)
            ->assertDontSee('Point of Sale — F&amp;B Edition', false);

        $this->actingAs($this->owner)
            ->get(route('pos.index'))
            ->assertStatus(200)
            ->assertSee('Kasir Utama')
            ->assertDontSee('Detail Order')
            ->assertDontSee('Dine-In');

        $this->actingAs($this->owner)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Komposisi Satuan')
            ->assertDontSee('Ringkasan Outlet F&amp;B', false);

        $this->actingAs($this->owner)
            ->get(route('products.index'))
            ->assertStatus(200)
            ->assertSee('Cetak Label')
            ->assertSee('Aktifkan Multi Satuan');

        $this->actingAs($this->owner)
            ->get(route('settings.index'))
            ->assertStatus(200)
            ->assertDontSee('Tema Tampilan Aplikasi');

        $this->actingAs($this->owner)
            ->get(route('owner.display'))
            ->assertStatus(200)
            ->assertSee('Retail POS Edition');

        $this->actingAs($this->owner)->post('/theme', ['theme' => 'fnb-tave'])->assertStatus(404);
    }

    public function test_retail_multi_unit_wholesale_checkout_and_dashboard_ratio(): void
    {
        $cat = Category::create(['name' => 'Sembako', 'slug' => 'sembako', 'icon' => 'package']);
        $pcs = Unit::create(['name' => 'Pcs', 'abbreviation' => 'pcs']);
        $dus = Unit::create(['name' => 'Dus', 'abbreviation' => 'dus']);

        $product = Product::create([
            'category_id' => $cat->id,
            'unit_id' => $pcs->id,
            'alt_unit_id' => $dus->id,
            'sku' => 'RET-MIE-01',
            'barcode' => '8990011223344',
            'name' => 'Mie Instan Goreng',
            'buy_price' => 2500,
            'sell_price' => 3500,
            'is_multi_unit' => true,
            'conversion_rate' => 40,
            'alt_buy_price' => 96000,
            'alt_sell_price' => 125000,
            'min_stock' => 10,
        ]);

        ProductStock::create([
            'product_id' => $product->id,
            'store_id' => $this->store->id,
            'qty' => 100,
        ]);

        // Wholesale (alt) checkout deducts 1 * 40 = 40 base qty
        $res = $this->actingAs($this->kasir)->postJson(route('checkout'), [
            'idempotency_key' => 'retail-wholesale-1',
            'payment_method' => 'cash',
            'amount_paid' => 150000,
            'shipping_cost' => 15000,
            'items' => [[
                'product_id' => $product->id,
                'qty' => 1,
                'sale_unit' => 'alt',
            ]],
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('data.subtotal', 125000)
            ->assertJsonPath('data.shipping_cost', 15000)
            ->assertJsonPath('data.grand_total', 140000);

        $this->assertDatabaseHas('product_stock', [
            'product_id' => $product->id,
            'qty' => 60,
        ]);

        // Dashboard API returns wholesale_retail breakdown
        $chartJson = $this->actingAs($this->owner)
            ->getJson(route('api.dashboard.chart-data', ['filter' => '7_days']))
            ->assertStatus(200)
            ->json();

        $this->assertEquals(125000, $chartJson['wholesale_retail']['alt']);
    }
}
