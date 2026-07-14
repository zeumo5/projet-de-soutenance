<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modele Eloquent de l'ecriture comptable (table ecritures).
 * Une ecriture regroupe plusieurs lignes en partie double (RG11).
 * La table ne porte pas de colonnes created_at / updated_at.
 */
class Ecriture extends Model
{
    protected $table = 'ecritures';
    protected $primaryKey = 'ecr_id';
    public $timestamps = false;

    protected $fillable = ['ecr_date', 'ecr_libelle', 'jou_code', 'ent_id'];

    // Une ecriture est composee de plusieurs lignes (debit / credit)
    public function lignes(): HasMany
    {
        return $this->hasMany(LigneEcriture::class, 'ecr_id', 'ecr_id');
    }
}
