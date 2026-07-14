<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modele Eloquent de la categorie de produits (table categories).
 * La table ne porte pas de colonnes created_at / updated_at.
 */
class Categorie extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'cat_id';
    public $timestamps = false;

    protected $fillable = ['cat_libelle', 'ent_id'];

    // Une categorie regroupe plusieurs produits (RG1)
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'cat_id');
    }
}
