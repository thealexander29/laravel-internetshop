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
            $table->foreignId('shipping_id')->after('user_id')->nullable()->index()->constrained('shippings');
            $table->foreignId('payment_id')->after('shipping_id')->nullable()->index()->constrained('payments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shipping_id']);
            $table->dropForeign(['payment_id']);
            $table->dropColumn('shipping_id');
            $table->dropColumn('payment_id');
        });
    }
};
