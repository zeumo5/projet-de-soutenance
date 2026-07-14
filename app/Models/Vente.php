<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modele Eloquent de la vente (table ventes).
 * Traduit l'entite VENTE du MCD et ses associations.
 */
class Vente extends Model
{
    protected $table = 'ventes';
    protected $primaryKey = 'ven_id';

    protected $fillable = ['ven_date', 'ven_montant_total', 'uti_id', 'cli_id', 'ent_id'];

    // Une vente est realisee par un utilisateur (RG6)
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'uti_id');
    }

    // Une vente peut concerner un client (RG6)
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'cli_id');
    }

    // Une vente genere une facture (RG8)
    public function facture(): HasOne
    {
        return $this->hasOne(Facture::class, 'ven_id');
    }

    // Une vente contient plusieurs produits avec quantite et prix (RG7)
    public function produits(): BelongsToMany
    {
        return $this->belongsToMany(Produit::class, 'ligne_vente', 'ven_id', 'pro_id')
                    ->withPivot('lv_quantite', 'lv_prix_unitaire');
    }
}
