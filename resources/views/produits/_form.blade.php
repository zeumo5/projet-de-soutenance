{{-- Formulaire partage entre la creation et l'edition d'un produit. --}}
<div style="display:grid;grid-template-columns:1.6fr 1fr;gap:18px;align-items:start">
  <div class="panel">
    <div class="panel-head"><div><h3>Informations du produit</h3><div class="sub">Champs marques d'une etoile obligatoires</div></div></div>

    @if($errors->any())
      <div class="badge b-bad" style="display:block;padding:10px 14px;margin-bottom:14px">Veuillez corriger les champs en erreur.</div>
    @endif

    <div class="form-grid">
      <div class="field full"><label>Designation <span class="req">*</span></label>
        <input name="pro_designation" value="{{ old('pro_designation', $produit->pro_designation) }}" required></div>
      <div class="field"><label>Code-barres <span class="hint">(scan ou saisie)</span></label>
        <div class="with-icon"><input name="pro_code_barre" value="{{ old('pro_code_barre', $produit->pro_code_barre) }}">
          <span class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 5v14M7 5v14M11 5v14M14 5v14M18 5v14M21 5v14"/></svg></span></div></div>
      <div class="field"><label>Categorie <span class="req">*</span></label>
        <select name="cat_id" required>
          <option value="">Choisir...</option>
          @foreach($categories as $c)
            <option value="{{ $c->cat_id }}" @selected(old('cat_id', $produit->cat_id) == $c->cat_id)>{{ $c->cat_libelle }}</option>
          @endforeach
        </select></div>
      <div class="field"><label>Prix d'achat HT</label>
        <div class="input-group"><input name="pro_prix_achat" type="number" step="0.01" value="{{ old('pro_prix_achat', $produit->pro_prix_achat ?? 0) }}"><span class="suffix">{{ $entreprise->par_devise }}</span></div></div>
      <div class="field"><label>Prix de vente TTC</label>
        <div class="input-group"><input name="pro_prix_vente" type="number" step="0.01" value="{{ old('pro_prix_vente', $produit->pro_prix_vente ?? 0) }}"><span class="suffix">{{ $entreprise->par_devise }}</span></div></div>
      <div class="field"><label>Quantite en stock</label>
        <input name="pro_quantite" type="number" value="{{ old('pro_quantite', $produit->pro_quantite ?? 0) }}"></div>
      <div class="field"><label>Seuil d'alerte <span class="hint">(RG5)</span></label>
        <input name="pro_seuil_alerte" type="number" value="{{ old('pro_seuil_alerte', $produit->pro_seuil_alerte ?? 0) }}"></div>
    </div>

    <div class="form-actions">
      <a class="btn btn-ghost" href="{{ route('produits.index') }}">Annuler</a>
      <button class="btn" type="submit">Enregistrer le produit</button>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head"><div><h3>Image du produit</h3><div class="sub">Facultatif</div></div></div>
    <label class="upload">
      <input type="file" name="pro_image" accept="image/*" hidden>
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#1f5fd6" stroke-width="1.6" style="margin-bottom:8px"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/></svg>
      <div>Glisser une image ici<br>ou <b>parcourir</b></div>
    </label>
  </div>
</div>
