<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modele Eloquent de la facture (table factures).
 * Une facture est editee a partir d'une vente (RG9). La table porte
 * created_at / updated_at : les horodatages Eloquent restent actifs.
 */
class Facture extends Model
{
    protected $table = 'factures';
    protected $primaryKey = 'fac_id';

    protected $fillable = [
        'fac_numero', 'fac_date', 'fac_echeance', 'fac_mode_reglement',
        'fac_montant', 'fac_statut', 'ven_id', 'ent_id',
    ];

    // Une facture provient d'une vente
    public function vente(): BelongsTo
    {
        return $this->belongsTo(Vente::class, 'ven_id');
    }

    // Une facture appartient a une entreprise (fournit le taux de taxe)
    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class, 'ent_id');
    }
}
