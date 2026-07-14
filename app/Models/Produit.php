<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modele Eloquent du produit (table produits).
 * Traduit l'entite PRODUIT du MCD et la table du MLD.
 */
class Produit extends Model
{
    protected $table = 'produits';
    protected $primaryKey = 'pro_id';

    protected $fillable = [
        'pro_designation', 'pro_code_barre', 'pro_prix_achat', 'pro_prix_vente',
        'pro_quantite', 'pro_seuil_alerte', 'cat_id', 'ent_id',
    ];

    // Un produit appartient a une categorie (RG1)
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'cat_id');
    }

    // Un produit possede plusieurs mouvements de stock (RG4)
    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class, 'pro_id');
    }

    // Un produit est fourni par plusieurs fournisseurs (RG3)
    public function fournisseurs(): BelongsToMany
    {
        return $this->belongsToMany(Fournisseur::class, 'fournir', 'pro_id', 'four_id');
    }

    // Indique si le produit a atteint son seuil d'alerte de stock
    public function estEnAlerte(): bool
    {
        return $this->pro_quantite <= $this->pro_seuil_alerte;
    }

    // Filtre multi-entreprise : ne retourne que les produits de l'entreprise courante
    public function scopeDeLEntreprise($query, int $entId)
    {
        return $query->where('ent_id', $entId);
    }
}
