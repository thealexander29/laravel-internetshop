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
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_published');
            $table->string('sku')->nullable()->after('content');
            $table->integer('old_price')->nullable()->after('price');
            $table->boolean('new')->nullable()->default(false)->after('count');
            $table->boolean('hit')->nullable()->default(false)->after('new');
            $table->boolean('active')->default(true)->after('hit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_published')->default(true)->after('count');
            $table->dropColumn('sku');
            $table->dropColumn('old_price');
            $table->dropColumn('new');
            $table->dropColumn('hit');
            $table->dropColumn('active');
        });
    }
};
