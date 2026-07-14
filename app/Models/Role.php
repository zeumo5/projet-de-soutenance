<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Role d'un utilisateur (table roles : Administrateur, Gestionnaire, Caissier).
 * La table ne porte pas de colonnes created_at / updated_at.
 */
class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'rol_id';
    public $timestamps = false;

    protected $fillable = ['rol_libelle', 'ent_id'];
}
