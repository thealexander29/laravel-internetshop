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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('code')->nullable()->after('title');
            $table->string('preview_image')->nullable()->after('code');
            $table->boolean('active')->default(true)->after('preview_image');
            $table->foreignId('parent_id')->nullable()->after('active')->index()->constrained('categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropColumn('preview_image');
            $table->dropColumn('active');
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
        });
    }
};
