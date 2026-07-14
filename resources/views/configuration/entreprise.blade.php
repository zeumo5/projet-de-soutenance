@extends('layouts.app')
@section('titre', 'Configuration de l\'entreprise')

@push('styles')
<style>
  .cfg{display:grid;grid-template-columns:1fr 1fr;gap:18px}
  .field{margin-bottom:14px}
  .field label{display:block;font-size:12px;font-weight:600;color:var(--navy);margin-bottom:5px}
  .field input,.field textarea,.field select{width:100%;border:1px solid var(--line);border-radius:9px;
    padding:9px 12px;font-size:13px;font-family:inherit;color:var(--ink);background:#fff}
  .field input:focus,.field textarea:focus,.field select:focus{outline:none;border-color:var(--blue);
    box-shadow:0 0 0 3px var(--blue-soft)}
  .tpl-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
  .tpl{border:2px solid var(--line);border-radius:11px;padding:12px;cursor:pointer;text-align:center;background:#fff}
  .tpl.sel{border-color:var(--blue);box-shadow:0 6px 16px rgba(31,95,214,.18)}
  .tpl .mini{height:74px;border-radius:7px;background:var(--soft);margin-bottom:8px;position:relative;overflow:hidden}
  .tpl .nm{font-size:12px;font-weight:600;color:var(--navy)}
  .btn{background:var(--blue);color:#fff;border:none;border-radius:10px;padding:11px 22px;font-weight:600;
    font-size:13px;cursor:pointer;box-shadow:0 6px 16px rgba(31,95,214,.3)}
  .btn-ghost{background:#fff;color:var(--navy);border:1px solid var(--line);box-shadow:none}
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('configuration.entreprise.save') }}" enctype="multipart/form-data">
  @csrf
  <div class="cfg">

    <div class="panel">
      <div class="panel-head"><div><h3>Identite de l'entreprise</h3><div class="sub">Ces informations figurent sur chaque facture</div></div></div>
      <div class="field"><label>Raison sociale</label><input name="ent_raison_sociale" value="{{ $entreprise->ent_raison_sociale }}" required></div>
      <div class="field"><label>Slogan / activite</label><input name="ent_slogan" value="{{ $entreprise->ent_slogan }}"></div>
      <div class="cfg" style="gap:12px">
        <div class="field"><label>RCCM</label><input name="ent_rccm" value="{{ $entreprise->ent_rccm }}"></div>
        <div class="field"><label>NIU (numero contribuable)</label><input name="ent_niu" value="{{ $entreprise->ent_niu }}"></div>
      </div>
      <div class="field"><label>Logo (image)</label><input type="file" name="ent_logo" accept="image/*"></div>
    </div>

    <div class="panel">
      <div class="panel-head"><div><h3>Coordonnees et parametres</h3><div class="sub">Adresse, contact et regles fiscales</div></div></div>
      <div class="field"><label>Adresse</label><input name="ent_adresse" value="{{ $entreprise->ent_adresse }}"></div>
      <div class="cfg" style="gap:12px">
        <div class="field"><label>Ville</label><input name="ent_ville" value="{{ $entreprise->ent_ville }}"></div>
        <div class="field"><label>Pays</label><input name="ent_pays" value="{{ $entreprise->ent_pays }}"></div>
      </div>
      <div class="cfg" style="gap:12px">
        <div class="field"><label>Telephone</label><input name="ent_telephone" value="{{ $entreprise->ent_telephone }}"></div>
        <div class="field"><label>Email</label><input name="ent_email" value="{{ $entreprise->ent_email }}"></div>
      </div>
      <div class="cfg" style="gap:12px">
        <div class="field"><label>Devise</label><input name="par_devise" value="{{ $entreprise->par_devise }}"></div>
        <div class="field"><label>Taux de TVA (%)</label><input name="par_taux_taxe" type="number" step="0.01" value="{{ $entreprise->par_taux_taxe }}"></div>
      </div>
    </div>

    <div class="panel" style="grid-column:1 / -1">
      <div class="panel-head"><div><h3>Modele de facture</h3><div class="sub">Choisissez l'apparence appliquee a vos factures</div></div></div>
      <div class="tpl-grid">
        @foreach(\App\Models\Entreprise::MODELES as $cle => $libelle)
          <label class="tpl {{ $entreprise->par_modele_facture === $cle ? 'sel' : '' }}">
            <input type="radio" name="par_modele_facture" value="{{ $cle }}" hidden {{ $entreprise->par_modele_facture === $cle ? 'checked' : '' }}>
            <div class="mini mini-{{ $cle }}"></div>
            <div class="nm">{{ $libelle }}</div>
          </label>
        @endforeach
      </div>
      <div class="field" style="margin-top:16px"><label>Mentions legales (pied de facture)</label>
        <textarea name="par_pied_facture" rows="2">{{ $entreprise->par_pied_facture }}</textarea></div>
    </div>

  </div>

  <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:6px">
    <a class="btn btn-ghost" href="{{ route('factures.apercu') }}">Apercu d'une facture</a>
    <button class="btn" type="submit">Enregistrer la configuration</button>
  </div>
</form>

<script>
  // selection visuelle du modele de facture
  document.querySelectorAll('.tpl').forEach(t => t.addEventListener('click', () => {
    document.querySelectorAll('.tpl').forEach(x => x.classList.remove('sel'));
    t.classList.add('sel'); t.querySelector('input').checked = true;
  }));
</script>
@endsection
