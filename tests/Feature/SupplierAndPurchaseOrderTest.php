<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SupplierAndPurchaseOrderTest extends TestCase
{
    use RefreshDatabase;

    protected Store $store;
    protected User $owner;
    protected User $admin;
    protected User $kasir;
    protected Category $category;
    protected Unit $pcsUnit;
    protected Unit $dusUnit;
    protected Product $multiUnitProduct;
    protected Product $singleUnitProduct;

    protected function setUp(): void
    {
        parent::setUp();

        $this->store = Store::create([
            'name' => 'Toko Grosir Test',
            'address' => 'Jl. Grosir No. 1',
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

        $this->admin = User::factory()->create([
            'store_id' => $this->store->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $this->admin->assignRole('Admin Toko');

        $this->kasir = User::factory()->create([
            'store_id' => $this->store->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $this->kasir->assignRole('Kasir');

        $this->category = Category::create([
            'name' => 'Sembako',
            'slug' => 'sembako',
            'icon' => 'shopping-bag',
        ]);

        $this->pcsUnit = Unit::create(['name' => 'Pcs', 'abbreviation' => 'pcs']);
        $this->dusUnit = Unit::create(['name' => 'Dus', 'abbreviation' => 'dus']);

        $this->multiUnitProduct = Product::create([
            'category_id' => $this->category->id,
            'unit_id' => $this->pcsUnit->id,
            'sku' => 'TEST-MULTI-01',
            'name' => 'Minyak Goreng 1L',
            'buy_price' => 15000,
            'sell_price' => 17500,
            'min_stock' => 12,
            'is_multi_unit' => true,
            'alt_unit_id' => $this->dusUnit->id,
            'conversion_rate' => 12,
            'alt_buy_price' => 178000,
            'alt_sell_price' => 204000,
        ]);

        $this->singleUnitProduct = Product::create([
            'category_id' => $this->category->id,
            'unit_id' => $this->pcsUnit->id,
            'sku' => 'TEST-SINGLE-01',
            'name' => 'Sabun Cair 450ml',
            'buy_price' => 18000,
            'sell_price' => 22000,
            'min_stock' => 10,
            'is_multi_unit' => false,
            'conversion_rate' => 1,
        ]);

        ProductStock::create([
            'store_id' => $this->store->id,
            'product_id' => $this->multiUnitProduct->id,
            'qty' => 10,
        ]);

        ProductStock::create([
            'store_id' => $this->store->id,
            'product_id' => $this->singleUnitProduct->id,
            'qty' => 5,
        ]);
    }

    public function test_rbac_blocks_kasir_and_allows_admin_and_owner(): void
    {
        $this->actingAs($this->kasir)->get(route('suppliers.index'))->assertForbidden();
        $this->actingAs($this->kasir)->get(route('purchases.index'))->assertForbidden();
        $this->actingAs($this->kasir)->get(route('purchases.create'))->assertForbidden();

        $this->actingAs($this->admin)->get(route('suppliers.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('purchases.index'))->assertOk();
        $this->actingAs($this->owner)->get(route('purchases.create'))->assertOk();
    }

    public function test_supplier_crud_and_delete_protection_when_linked_to_po(): void
    {
        $this->actingAs($this->admin)
            ->post(route('suppliers.store'), [
                'name' => 'PT Distributor Utama',
                'contact_person' => 'Andi',
                'phone' => '0811223344',
                'email' => 'andi@distributor.id',
                'address' => 'Surabaya',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $supplier = Supplier::where('name', 'PT Distributor Utama')->firstOrFail();
        $this->assertTrue($supplier->is_active);

        $this->actingAs($this->admin)
            ->put(route('suppliers.update', $supplier), [
                'name' => 'PT Distributor Utama Nusantara',
                'contact_person' => 'Budi',
                'phone' => '0811223355',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $supplier->refresh();
        $this->assertSame('PT Distributor Utama Nusantara', $supplier->name);

        // Create PO linked to supplier
        $this->actingAs($this->admin)
            ->post(route('purchases.store'), [
                'supplier_id' => $supplier->id,
                'action' => 'draft',
                'items' => [
                    [
                        'product_id' => $this->singleUnitProduct->id,
                        'qty' => 4,
                        'purchase_unit' => 'base',
                        'buy_price' => 18000,
                    ],
                ],
            ])
            ->assertRedirect();

        // Deleting supplier linked to PO must be rejected
        $this->actingAs($this->admin)
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);
    }

    public function test_draft_po_receive_converts_multi_unit_updates_hpp_and_writes_stock_history(): void
    {
        $supplier = Supplier::create([
            'name' => 'CV Makmur Grosir',
            'is_active' => true,
        ]);

        // Create Draft PO: 2 Dus Minyak Goreng (2 * 12 = 24 pcs) @ 186.000 + 5 Pcs Sabun @ 19.000
        $response = $this->actingAs($this->admin)
            ->post(route('purchases.store'), [
                'supplier_id' => $supplier->id,
                'notes' => 'SJ-001',
                'action' => 'draft',
                'update_product_buy_price' => 1,
                'items' => [
                    [
                        'product_id' => $this->multiUnitProduct->id,
                        'qty' => 2,
                        'purchase_unit' => 'alt',
                        'buy_price' => 186000,
                    ],
                    [
                        'product_id' => $this->singleUnitProduct->id,
                        'qty' => 5,
                        'purchase_unit' => 'base',
                        'buy_price' => 19000,
                    ],
                ],
            ]);

        $purchase = Purchase::firstOrFail();
        $response->assertRedirect(route('purchases.show', $purchase));

        $this->assertSame(Purchase::STATUS_DRAFT, $purchase->status);
        $this->assertEquals(467000, (int) $purchase->grand_total); // (2 * 186000) + (5 * 19000)

        // Stock must remain unchanged while Draft
        $multiStock = ProductStock::where('product_id', $this->multiUnitProduct->id)->firstOrFail();
        $singleStock = ProductStock::where('product_id', $this->singleUnitProduct->id)->firstOrFail();
        $this->assertEquals(10.0, (float) $multiStock->qty);
        $this->assertEquals(5.0, (float) $singleStock->qty);

        // Receive PO
        $this->actingAs($this->admin)
            ->post(route('purchases.receive', $purchase))
            ->assertRedirect(route('purchases.show', $purchase))
            ->assertSessionHas('success');

        $purchase->refresh();
        $multiStock->refresh();
        $singleStock->refresh();
        $this->multiUnitProduct->refresh();
        $this->singleUnitProduct->refresh();

        $this->assertSame(Purchase::STATUS_COMPLETED, $purchase->status);
        $this->assertNotNull($purchase->received_at);
        $this->assertEquals(34.0, (float) $multiStock->qty); // 10 + 24 pcs
        $this->assertEquals(10.0, (float) $singleStock->qty); // 5 + 5 pcs

        // HPP updated automatically
        $this->assertEquals(186000, (int) $this->multiUnitProduct->alt_buy_price);
        $this->assertEquals(15500, (int) $this->multiUnitProduct->buy_price); // 186000 / 12
        $this->assertEquals(19000, (int) $this->singleUnitProduct->buy_price);

        // Ledger StockMovement written
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->multiUnitProduct->id,
            'movement_type' => 'in',
            'reference_type' => PurchaseItem::class,
        ]);

        // Double receive must fail safely without adding stock again
        $this->actingAs($this->admin)
            ->post(route('purchases.receive', $purchase))
            ->assertSessionHas('error');

        $multiStock->refresh();
        $this->assertEquals(34.0, (float) $multiStock->qty);

        // Unified stock history endpoint shows Pembelian PO
        $this->actingAs($this->admin)
            ->getJson(route('stock.history', $multiStock))
            ->assertOk()
            ->assertJsonFragment([
                'type' => 'purchase',
                'source_label' => 'Pembelian PO',
            ]);
    }

    public function test_receive_immediately_without_hpp_update_preserves_product_buy_price(): void
    {
        $this->actingAs($this->owner)
            ->post(route('purchases.store'), [
                'action' => 'receive',
                'update_product_buy_price' => 0,
                'items' => [
                    [
                        'product_id' => $this->singleUnitProduct->id,
                        'qty' => 8,
                        'purchase_unit' => 'base',
                        'buy_price' => 21000,
                    ],
                ],
            ])
            ->assertRedirect();

        $purchase = Purchase::firstOrFail();
        $this->assertSame(Purchase::STATUS_COMPLETED, $purchase->status);

        $singleStock = ProductStock::where('product_id', $this->singleUnitProduct->id)->firstOrFail();
        $this->assertEquals(13.0, (float) $singleStock->qty); // 5 + 8

        $this->singleUnitProduct->refresh();
        $this->assertEquals(18000, (int) $this->singleUnitProduct->buy_price); // Preserved
    }

    public function test_cancel_draft_po_and_enforce_store_isolation(): void
    {
        $this->actingAs($this->admin)
            ->post(route('purchases.store'), [
                'action' => 'draft',
                'items' => [
                    [
                        'product_id' => $this->singleUnitProduct->id,
                        'qty' => 3,
                        'purchase_unit' => 'base',
                        'buy_price' => 18000,
                    ],
                ],
            ]);

        $purchase = Purchase::firstOrFail();

        // Another store user cannot view or mutate this PO
        $otherStore = Store::create(['name' => 'Cabang Lain', 'is_active' => true]);
        $otherAdmin = User::factory()->create([
            'store_id' => $otherStore->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $otherAdmin->assignRole('Admin Toko');

        $this->actingAs($otherAdmin)->get(route('purchases.show', $purchase))->assertForbidden();
        $this->actingAs($otherAdmin)->post(route('purchases.receive', $purchase))->assertForbidden();

        // Cancel Draft PO
        $this->actingAs($this->admin)
            ->post(route('purchases.cancel', $purchase))
            ->assertRedirect(route('purchases.show', $purchase));

        $purchase->refresh();
        $this->assertSame(Purchase::STATUS_CANCELLED, $purchase->status);
    }

    public function test_missing_photo_returns_null_and_demo_retail_clean_command_works(): void
    {
        $fnbCat = Category::create(['name' => 'Kopi', 'slug' => 'kopi', 'icon' => 'coffee']);
        $fnbProduct = Product::create([
            'category_id' => $fnbCat->id,
            'unit_id' => $this->pcsUnit->id,
            'sku' => 'FNB-001',
            'name' => 'Iced Coffee Latte',
            'photo' => 'images/demo-fnb/iced-latte.jpg',
            'buy_price' => 9000,
            'sell_price' => 24000,
        ]);

        // Missing file must return null instead of a broken 404 asset URL
        $this->assertNull($fnbProduct->photo_url);

        $this->artisan('pos:demo-retail', ['--clean' => true])
            ->assertExitCode(0);

        $this->assertDatabaseMissing('products', ['id' => $fnbProduct->id]);
        $this->assertDatabaseMissing('categories', ['id' => $fnbCat->id]);
        $this->assertGreaterThanOrEqual(12, Product::where('sku', 'like', 'GR-%')->count());
        $this->assertGreaterThanOrEqual(3, Supplier::count());
        $this->assertGreaterThanOrEqual(2, Purchase::count());
    }
}
