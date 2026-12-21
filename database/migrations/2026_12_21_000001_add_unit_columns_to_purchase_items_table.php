<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->boolean('update_product_buy_price')->default(true)->after('notes');
        });

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->decimal('qty', 12, 3)->default(0)->change();
            $table->string('purchase_unit', 10)->default('base')->after('qty');
            $table->decimal('base_qty', 12, 3)->default(0)->after('purchase_unit');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_items', function (Blueprint $table) {
            $table->dropColumn(['purchase_unit', 'base_qty']);
            $table->integer('qty')->default(0)->change();
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('update_product_buy_price');
        });
    }
};
