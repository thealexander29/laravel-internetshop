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
        Schema::table('orders', function (Blueprint $table) {
            $table->integer('sub_total')->nullable()->after('payment_id');
            $table->integer('discount')->nullable()->after('sub_total');
            $table->integer('delivery')->nullable()->after('discount');
            $table->renameColumn('total_price', 'total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('sub_total');
            $table->dropColumn('discount');
            $table->dropColumn('delivery');
            $table->renameColumn('total', 'total_price');
        });
    }
};
