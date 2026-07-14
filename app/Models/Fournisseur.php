<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modele Eloquent du fournisseur (table fournisseurs).
 * Un fournisseur fournit plusieurs produits (association fournir du MCD, RG3).
 */
class Fournisseur extends Model
{
    protected $table = 'fournisseurs';
    protected $primaryKey = 'four_id';
    public $timestamps = false; // la table fournisseurs ne porte pas de colonnes created_at / updated_at

    protected $fillable = ['four_nom', 'four_telephone', 'four_email', 'ent_id'];

    public function produits(): BelongsToMany
    {
        return $this->belongsToMany(Produit::class, 'fournir', 'four_id', 'pro_id');
    }

    public function scopeDeLEntreprise($query, int $entId)
    {
        return $query->where('ent_id', $entId);
    }
}
