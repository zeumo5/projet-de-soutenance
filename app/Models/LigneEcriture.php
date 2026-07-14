<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modele Eloquent de la ligne d'ecriture (table ligne_ecriture).
 * Cle primaire composite (ecr_id, cpt_numero) : pas d'auto-increment,
 * pas d'horodatage. Chaque ligne porte un montant au debit ou au credit.
 */
class LigneEcriture extends Model
{
    protected $table = 'ligne_ecriture';
    protected $primaryKey = 'ecr_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['ecr_id', 'cpt_numero', 'ent_id', 'debit', 'credit'];

    // Une ligne appartient a une ecriture
    public function ecriture(): BelongsTo
    {
        return $this->belongsTo(Ecriture::class, 'ecr_id', 'ecr_id');
    }
}
