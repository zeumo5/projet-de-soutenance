{{-- Formulaire partage entre la creation et l'edition d'un fournisseur. --}}
<div class="panel">
  <div class="panel-head"><div><h3>Fiche fournisseur</h3><div class="sub">Le suivi des dettes s'appuiera sur le compte 401</div></div></div>

  @if($errors->any())
    <div class="badge b-bad" style="display:block;padding:10px 14px;margin-bottom:14px">Veuillez corriger les champs en erreur.</div>
  @endif

  <div class="form-grid">
    <div class="field full"><label>Nom / raison sociale <span class="req">*</span></label>
      <input name="four_nom" value="{{ old('four_nom', $fournisseur->four_nom) }}" required></div>
    <div class="field"><label>Telephone</label>
      <input name="four_telephone" value="{{ old('four_telephone', $fournisseur->four_telephone) }}"></div>
    <div class="field"><label>Email</label>
      <input name="four_email" type="email" value="{{ old('four_email', $fournisseur->four_email) }}"></div>
  </div>

  <div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('fournisseurs.index') }}">Annuler</a>
    <button class="btn" type="submit">Enregistrer le fournisseur</button>
  </div>
</div>
