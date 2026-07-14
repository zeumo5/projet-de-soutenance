<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration d'exemple : creation de la table produits.
 * Elle traduit la relation PRODUIT du MLD. Les autres tables suivent le meme principe.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id('pro_id');
            $table->string('pro_designation', 150);
            $table->string('pro_code_barre', 50)->nullable()->unique();
            $table->decimal('pro_prix_achat', 12, 2)->default(0);
            $table->decimal('pro_prix_vente', 12, 2)->default(0);
            $table->integer('pro_quantite')->default(0);
            $table->integer('pro_seuil_alerte')->default(0);
            $table->foreignId('cat_id')->constrained('categories', 'cat_id');
            $table->foreignId('ent_id')->constrained('entreprises', 'ent_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
