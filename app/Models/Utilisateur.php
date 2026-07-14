<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modele d'authentification (table utilisateurs).
 *
 * La table utilise des noms de colonnes propres au projet (uti_email,
 * uti_mot_de_passe). Pour que le systeme de connexion de Laravel fonctionne
 * sans renommer la base, on indique ici :
 *  - la table et sa cle primaire,
 *  - la colonne qui contient le mot de passe chiffre, via getAuthPassword(),
 *  - le rattachement au role et a l'entreprise.
 *
 * La connexion se fait alors avec Auth::attempt(['uti_email' => ..., 'password' => ...]) :
 * Laravel recherche l'utilisateur sur uti_email et compare le mot de passe saisi
 * au hachage retourne par getAuthPassword().
 */
class Utilisateur extends Authenticatable
{
    protected $table = 'utilisateurs';
    protected $primaryKey = 'uti_id';

    protected $fillable = [
        'uti_nom', 'uti_email', 'uti_mot_de_passe', 'rol_id', 'ent_id',
    ];

    protected $hidden = [
        'uti_mot_de_passe',
    ];

    /**
     * Indique a Laravel quelle colonne contient le mot de passe chiffre.
     * Sans cette methode, Laravel chercherait une colonne nommee "password".
     */
    public function getAuthPassword()
    {
        return $this->uti_mot_de_passe;
    }

    /** Role de l'utilisateur (Administrateur, Gestionnaire, Caissier). */
    public function role(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Role::class, 'rol_id', 'rol_id');
    }

    /** Entreprise de rattachement (cloisonnement multi-entreprise). */
    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Entreprise::class, 'ent_id', 'ent_id');
    }
}
