<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modele Eloquent du mouvement de stock (table mouvements_stock).
 * Chaque entree ou sortie de stock est tracee ici (RG4).
 * La table ne porte pas de colonnes created_at / updated_at.
 */
class MouvementStock extends Model
{
    protected $table = 'mouvements_stock';
    protected $primaryKey = 'mvt_id';
    public $timestamps = false;

    protected $fillable = ['mvt_type', 'mvt_quantite', 'mvt_date', 'mvt_motif', 'pro_id', 'ent_id'];

    // Un mouvement concerne un produit
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'pro_id');
    }
}
