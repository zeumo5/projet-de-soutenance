{{-- Formulaire partage entre la creation et l'edition d'un client. --}}
<div class="panel">
  <div class="panel-head"><div><h3>Fiche client</h3><div class="sub">Le NIU et l'adresse figureront sur les factures (conformite OHADA)</div></div></div>

  @if($errors->any())
    <div class="badge b-bad" style="display:block;padding:10px 14px;margin-bottom:14px">Veuillez corriger les champs en erreur.</div>
  @endif

  <div class="form-grid">
    <div class="field full"><label>Nom / raison sociale <span class="req">*</span></label>
      <input name="cli_nom" value="{{ old('cli_nom', $client->cli_nom) }}" required></div>
    <div class="field"><label>NIU (numero contribuable)</label>
      <input name="cli_niu" value="{{ old('cli_niu', $client->cli_niu) }}"></div>
    <div class="field"><label>Telephone</label>
      <input name="cli_telephone" value="{{ old('cli_telephone', $client->cli_telephone) }}"></div>
    <div class="field full"><label>Adresse</label>
      <input name="cli_adresse" value="{{ old('cli_adresse', $client->cli_adresse) }}"></div>
    <div class="field"><label>Email</label>
      <input name="cli_email" type="email" value="{{ old('cli_email', $client->cli_email) }}"></div>
  </div>

  <div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('clients.index') }}">Annuler</a>
    <button class="btn" type="submit">Enregistrer le client</button>
  </div>
</div>
