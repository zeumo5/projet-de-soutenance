<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modele Eloquent du client (table clients).
 * Le NIU et l'adresse servent aux mentions obligatoires des factures OHADA.
 */
class Client extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'cli_id';
    public $timestamps = false; // la table clients ne porte pas de colonnes created_at / updated_at

    protected $fillable = [
        'cli_nom', 'cli_niu', 'cli_adresse', 'cli_telephone', 'cli_email', 'ent_id',
    ];

    public function scopeDeLEntreprise($query, int $entId)
    {
        return $query->where('ent_id', $entId);
    }
}
