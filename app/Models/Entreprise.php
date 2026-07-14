<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Entreprise : porte l'identite et la configuration personnalisee.
 *
 * Toutes les informations affichees sur les factures (raison sociale, RCCM, NIU,
 * adresse, logo, taux de taxe, modele de facture, pied de page legal) proviennent
 * de cette table. Comme chaque table du systeme reference ent_id, le logiciel est
 * multi-entreprise : il suffit de renseigner cette fiche pour adapter l'outil a une
 * nouvelle entreprise, sans toucher au code.
 */
class Entreprise extends Model
{
    protected $table = 'entreprises';
    protected $primaryKey = 'ent_id';

    protected $fillable = [
        'ent_raison_sociale', 'ent_slogan', 'ent_logo', 'ent_rccm', 'ent_niu',
        'ent_capital', 'ent_adresse', 'ent_ville', 'ent_pays', 'ent_telephone',
        'ent_email', 'par_devise', 'par_taux_taxe', 'par_format_facture',
        'par_modele_facture', 'par_pied_facture',
    ];

    /** Modeles de facture proposes (cle => libelle lisible). */
    public const MODELES = [
        'classique' => 'Classique OHADA',
        'moderne'   => 'Moderne a bandeau',
        'epure'     => 'Epure minimaliste',
        'recu'      => 'Recu ticket de caisse',
    ];

    /** Ligne d'adresse complete prete a afficher. */
    public function adresseComplete(): string
    {
        return collect([$this->ent_adresse, $this->ent_ville, $this->ent_pays])
            ->filter()->implode(', ');
    }

    /** URL du logo, ou un logo par defaut si l'entreprise n'en a pas charge. */
    public function logoUrl(): string
    {
        return $this->ent_logo
            ? asset('storage/' . $this->ent_logo)
            : asset('img/logo.png');
    }
}
