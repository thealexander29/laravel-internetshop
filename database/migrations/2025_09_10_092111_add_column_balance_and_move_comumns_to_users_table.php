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
        Schema::table('users', function (Blueprint $table) {
            $table->string('surname')->nullable()->after('name')->change();
            $table->string('patronymic')->nullable()->after('surname')->change();
            $table->integer('age')->nullable()->after('email_verified_at')->change();
            $table->string('address')->nullable()->after('age')->change();
            $table->unsignedSmallInteger('gender')->nullable()->after('address')->change();
            $table->integer('balance')->default(0)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('surname')->nullable()->after('updated_at')->change();
            $table->string('patronymic')->nullable()->after('surname')->change();
            $table->integer('age')->nullable()->after('patronymic')->change();
            $table->string('address')->nullable()->after('age')->change();
            $table->unsignedSmallInteger('gender')->nullable()->after('address')->change();
            $table->dropColumn('balance');
        });
    }
};
