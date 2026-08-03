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
            $table->date('opened_at')->change();
            $table->date('closed_at')->nullable()->change();
            $table->string('market_session', 20)->nullable()->after('closed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('operations', function (Blueprint $table) {
            $table->dropColumn('market_session');
            $table->dateTime('opened_at')->change();
            $table->dateTime('closed_at')->nullable()->change();
        });
    }
};
