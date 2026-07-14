<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ligne_vente', function (Blueprint $table) {
            $table->decimal('lv_remise', 12, 2)
                  ->default(0)
                  ->after('lv_prix_unitaire');
        });
    }

    public function down(): void
    {
        Schema::table('ligne_vente', function (Blueprint $table) {
            $table->dropColumn('lv_remise');
        });
    }
};