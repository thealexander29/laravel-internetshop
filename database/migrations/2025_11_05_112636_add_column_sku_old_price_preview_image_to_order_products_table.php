<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_products', function (Blueprint $table) {
            $table->string('sku')->nullable()->after('title');
            $table->string('preview_image')->nullable()->after('sku');
            $table->integer('old_price')->nullable()->after('price');
            $table->integer('sub_total')->nullable()->after('quantity');
            $table->integer('discount')->nullable()->after('sub_total');
            $table->renameColumn('price_total', 'total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_products', function (Blueprint $table) {
            $table->dropColumn('sku');
            $table->dropColumn('preview_image');
            $table->dropColumn('old_price');
            $table->dropColumn('sub_total');
            $table->dropColumn('discount');
            $table->renameColumn('total', 'price_total');
        });
    }
};
