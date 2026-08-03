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
        Schema::table('operations', function (Blueprint $table) {
            $table->decimal('entry_price', 20, 8)->change();
            $table->decimal('exit_price', 20, 8)->nullable()->change();
            $table->decimal('quantity', 20, 8)->change();
            $table->decimal('fees', 20, 8)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('operations', function (Blueprint $table) {
            $table->decimal('entry_price', 14, 4)->change();
            $table->decimal('exit_price', 14, 4)->nullable()->change();
            $table->decimal('quantity', 14, 4)->change();
            $table->decimal('fees', 14, 4)->default(0)->change();
        });
    }
};
