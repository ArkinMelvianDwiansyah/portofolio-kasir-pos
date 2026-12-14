<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Shift;
use App\Models\Store;
use App\Models\Transaction;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\FnbDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MultiThemeAndFnbTest extends TestCase
{
    use RefreshDatabase;

    protected Store $store;
    protected User $owner;
    protected User $kasir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->store = Store::create([
            'name' => 'Tave Coffee Test',
            'address' => 'Jl. Kemang No. 1',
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

    public function test_theme_switcher_resolves_tema_b_and_falls_back_cleanly(): void
    {
        // Default theme (classic) and no visible theme-switcher pills in public UI
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertDontSee('Point of Sale — F&amp;B Edition', false)
            ->assertDontSee('Pilih Tema UI');

        // Switch via query parameter on login
        $this->get(route('login', ['theme' => 'fnb-tave']))
            ->assertStatus(200)
            ->assertSee('Point of Sale — F&amp;B Edition', false)
            ->assertDontSee('Pilih Tema UI');

        // Authenticated views render Tema B overrides and fallback pages wrap in Tema B layout
        $this->actingAs($this->owner)
            ->get(route('pos.index'))
            ->assertStatus(200)
            ->assertSee('Detail Order')
            ->assertSee('Dine-In')
            ->assertSee('Takeaway')
            ->assertSee('Buka Menu Navigasi')
            ->assertDontSee('posNavCompact')
            ->assertDontSee('Ciutkan / Lebarkan Sidebar')
            ->assertDontSee('Pilih Tema UI');

        $this->actingAs($this->owner)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Ringkasan Outlet F&amp;B', false)
            ->assertSee('theme-fnb-tave')
            ->assertSee('badgeClass(');

        $this->actingAs($this->owner)
            ->get(route('categories.index'))
            ->assertStatus(200)
            ->assertSee('F&amp;B POS Edition', false)
            ->assertSee('theme-fnb-tave');

        // Switch back to classic via POST /theme
        $this->actingAs($this->owner)
            ->post(route('theme.switch'), ['theme' => 'classic'])
            ->assertRedirect();

        $this->actingAs($this->owner)
            ->get(route('pos.index'))
            ->assertStatus(200)
            ->assertSee('Kasir Utama')
            ->assertDontSee('Detail Order');

        // Invalid theme rejected
        $this->actingAs($this->owner)
            ->post(route('theme.switch'), ['theme' => 'unknown-theme'])
            ->assertSessionHasErrors('theme');
    }

    public function test_owner_can_persist_default_theme_from_settings_page(): void
    {
        $this->actingAs($this->owner)
            ->get(route('settings.index'))
            ->assertStatus(200)
            ->assertSee('Tema Tampilan Aplikasi');

        $this->actingAs($this->owner)
            ->post(route('settings.store.update'), [
                'name' => $this->store->name,
                'ui_theme' => 'fnb-tave',
            ])
            ->assertRedirect(route('settings.index'));

        $this->assertDatabaseHas('settings', [
            'key' => 'ui_theme',
            'value' => 'fnb-tave',
        ]);

        // Even after logging out and clearing session (new visitor), saved setting renders Tema B by default
        auth()->logout();
        $this->flushSession();
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Point of Sale — F&amp;B Edition', false);
    }

    public function test_fnb_checkout_persists_order_type_table_guest_and_item_notes_on_receipts(): void
    {
        $this->seed(FnbDemoSeeder::class);
        $latte = Product::where('sku', 'FNB-001')->firstOrFail();

        $response = $this->actingAs($this->kasir)->postJson(route('checkout'), [
            'idempotency_key' => 'fnb-order-001',
            'payment_method' => 'cash',
            'amount_paid' => 60000,
            'order_type' => 'dine_in',
            'table_number' => 'M-04',
            'guest_name' => 'Daffa',
            'items' => [
                [
                    'product_id' => $latte->id,
                    'qty' => 2,
                    'sale_unit' => 'base',
                    'notes' => 'Less Ice, Less Sugar',
                ],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.order_type', 'dine_in')
            ->assertJsonPath('data.table_number', 'M-04')
            ->assertJsonPath('data.guest_name', 'Daffa');

        $transaction = Transaction::where('idempotency_key', 'fnb-order-001')->firstOrFail();
        $this->assertSame('Less Ice, Less Sugar', $transaction->items()->firstOrFail()->notes);

        // Thermal / halfpage receipt renders F&B details
        $this->actingAs($this->kasir)
            ->get(route('transactions.receipt', $transaction))
            ->assertStatus(200)
            ->assertSee('Tipe: Dine-In')
            ->assertSee('Meja: M-04')
            ->assertSee('Daffa')
            ->assertSee('Catatan: Less Ice, Less Sugar');

        // Raw receipt renders F&B details
        $this->actingAs($this->kasir)
            ->getJson(route('transactions.raw-receipt', $transaction))
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $rawText = $this->actingAs($this->kasir)
            ->getJson(route('transactions.raw-receipt', $transaction))
            ->json('raw_text');
        $this->assertStringContainsString('Tipe: Dine-In (Meja M-04)', $rawText);
        $this->assertStringContainsString('Tamu: Daffa', $rawText);
        $this->assertStringContainsString('* Less Ice, Less Sugar', $rawText);

        // Takeaway clears table_number cleanly
        $takeawayRes = $this->actingAs($this->kasir)->postJson(route('checkout'), [
            'idempotency_key' => 'fnb-order-002',
            'payment_method' => 'qris',
            'order_type' => 'takeaway',
            'table_number' => 'M-99',
            'guest_name' => 'Sinta',
            'items' => [
                [
                    'product_id' => $latte->id,
                    'qty' => 1,
                    'sale_unit' => 'base',
                ],
            ],
        ]);

        $takeawayRes->assertStatus(200)
            ->assertJsonPath('data.order_type', 'takeaway')
            ->assertJsonPath('data.table_number', null);
    }

    public function test_fnb_demo_seeder_and_clean_command_preserve_transacted_items(): void
    {
        $cat = Category::create(['name' => 'Retail Lama', 'slug' => 'retail-lama']);
        $unit = Unit::create(['name' => 'Pcs', 'abbreviation' => 'pcs']);

        $unusedRetail = Product::create([
            'category_id' => $cat->id,
            'unit_id' => $unit->id,
            'sku' => 'RET-UNUSED',
            'name' => 'Produk Retail Tanpa Transaksi',
            'buy_price' => 1000,
            'sell_price' => 2000,
            'min_stock' => 1,
        ]);

        $transactedRetail = Product::create([
            'category_id' => $cat->id,
            'unit_id' => $unit->id,
            'sku' => 'RET-USED',
            'name' => 'Produk Retail Pernah Terjual',
            'buy_price' => 1000,
            'sell_price' => 2000,
            'min_stock' => 1,
        ]);
        ProductStock::create(['product_id' => $transactedRetail->id, 'store_id' => $this->store->id, 'qty' => 10]);

        $this->actingAs($this->kasir)->postJson(route('checkout'), [
            'idempotency_key' => 'retail-tx-1',
            'payment_method' => 'cash',
            'amount_paid' => 2000,
            'items' => [['product_id' => $transactedRetail->id, 'qty' => 1]],
        ])->assertStatus(200);

        $this->artisan('pos:demo-fnb', ['--clean' => true])->assertExitCode(0);

        $this->assertSoftDeleted('products', ['id' => $unusedRetail->id]);
        $this->assertDatabaseHas('products', ['id' => $transactedRetail->id, 'deleted_at' => null]);

        $fnbLatte = Product::where('sku', 'FNB-001')->firstOrFail();
        $this->assertFileExists(public_path($fnbLatte->photo));
        $this->assertStringContainsString('/images/demo-fnb/iced-latte.jpg', (string) $fnbLatte->photo_url);
    }
}
