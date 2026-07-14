@extends('layouts.app')
@section('titre', 'Point de vente')

@push('styles')
<style>
  .pos{display:grid;grid-template-columns:1.5fr 1fr;gap:18px;align-items:start}
  .scanbar{display:flex;gap:10px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:12px;padding:10px 12px;margin-bottom:16px;box-shadow:var(--shadow-sm)}
  .scanbar .sc{flex:1;border:none;outline:none;font-size:15px;color:var(--ink);font-family:inherit}
  .pgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
  .pcard{background:#fff;border:1px solid var(--line);border-radius:12px;padding:13px;cursor:pointer;box-shadow:var(--shadow-sm);transition:.15s}
  .pcard:hover{border-color:var(--blue);transform:translateY(-2px)}
  .pcard .ico{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:700;margin-bottom:9px;background:var(--blue-soft);color:var(--blue)}
  .pcard .n{font-weight:600;font-size:13px;color:var(--ink)}
  .pcard .p{color:var(--blue);font-weight:700;font-size:14px;margin-top:3px}
  .pcard .s{font-size:11px;color:var(--muted)}
  .cart{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow);overflow:hidden}
  .cart .h{background:var(--navy);color:#fff;padding:14px 18px;font-weight:700;display:flex;justify-content:space-between;align-items:center}
  .cart .body{padding:6px 18px;min-height:60px}
  .citem{display:flex;align-items:center;gap:11px;padding:11px 0;border-bottom:1px solid var(--line)}
  .citem:last-child{border:none}
  .citem .n{flex:1}.citem .n b{font-size:13px}.citem .n span{font-size:11px;color:var(--muted);display:block}
  .totbox{padding:14px 18px;border-top:1px dashed var(--line)}
  .totline{display:flex;justify-content:space-between;font-size:13px;color:var(--muted);margin-bottom:6px}
  .totline.big{font-size:20px;font-weight:800;color:var(--navy);margin-top:8px}
  .pay{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:10px;
    margin:14px 18px;
}

.pay label{
    border:2px solid #dbe3ff;
    border-radius:12px;
    padding:12px;
    text-align:center;
    font-size:14px;
    font-weight:600;
    color:#555;
    background:#fff;
    cursor:pointer;
    transition:.25s;
}

.pay label:hover{
    border-color:#4f46e5;
    color:#4f46e5;
}

.pay label.sel{
    background:#eef2ff;
    border-color:#4f46e5;
    color:#4f46e5;
}
  .camera{background:#0e1730;border:1px solid var(--line);border-radius:12px;height:120px;color:#7d88ad;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;font-size:12px;margin-bottom:16px;cursor:pointer}
  .cart table {
    border-collapse: collapse;
    width: 100%;
}
/*pour aligner les prix*/
.mono{
    font-weight:700;
    white-space:nowrap;
}

.cart tbody tr {
    border-bottom: 1px solid #eee;
}

.cart td{
    padding:5px 4px;
    vertical-align:middle;
}
.cart td:first-child{
    width:35%;
    font-weight:600;
}

.cart td:nth-child(2){
    width:90px;
    text-align:center;
}

.cart td:nth-child(3),
.cart td:nth-child(4){
    width:80px;
    text-align:right;
    white-space:nowrap;
}

.cart td:last-child{
    width:45px;
    text-align:center;
}

/* cellule quantité */
.qte-box{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

/* boutons + et - */
.qte-btn{
    width:32px;
    height:32px;
    border:none;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    font-weight:bold;
    color:#fff;
    cursor:pointer;
    transition:.2s;
}

/* bouton - orange */
.qte-btn.moins{
    background:#f97316;
}

/* bouton + vert */
.qte-btn.plus{
    background:#22c55e;
}

.qte-btn:hover{
    transform:scale(1.05);
}

.qte-valeur{
    min-width:20px;
    text-align:center;
    font-weight:700;
    font-size:16px;
}


.delete-btn{
    width:34px;
    height:34px;
    border:none;
    border-radius:8px;
    background:#ef4444;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    transition:.2s;
}

.delete-btn:hover{
    background:#dc2626;
    transform:scale(1.05);
}

/* colonne quantité centrée */
.cart td:nth-child(2) {
    text-align: center;
}

/* total panier */
.totline {
    display: flex;
    justify-content: space-between;
    padding: 4px 0;
}

.totline.big {
    font-size: 18px;
    font-weight: bold;
}
/*ajouter client au niveau de la caisse*/
.modal-client{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.45);
    z-index:9999;
}

.modal-client-content{
    background:#fff;
    width:700px;
    max-width:95%;
    margin:40px auto;
    border-radius:12px;
    overflow:hidden;
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 20px;
    background:#1f2937;
    color:#fff;
}

.close-modal{
    border:none;
    background:none;
    color:#fff;
    font-size:22px;
    cursor:pointer;
}

.btn-remise{
    margin-top:6px;
    width:34px;
    height:34px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:#fff;
    cursor:pointer;
    transition:.2s;
}

.btn-remise:hover{
    background:#1d4ed8;
    transform:scale(1.05);
}
</style>
@endpush

@section('content')
<div class="pos">
  <div>
    <div class="scanbar">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1f5fd6" stroke-width="2"><path d="M3 5v14M7 5v14M11 5v14M14 5v14M18 5v14M21 5v14"/></svg>
      <input class="sc" id="champ-scan" placeholder="Scanner ou saisir un code-barres, ou cliquer un produit" autofocus>
      <span class="badge b-ok">Douchette prete</span>
    </div>
    <div class="pgrid" id="grille-produits">
      @forelse(($produits ?? collect()) as $p)
        <div class="pcard"
     onclick='ajouterProduitDepuisCarte(
        {{ $p->pro_id }},
        @json($p->pro_designation),
        {{ $p->pro_prix_vente }}
     )'>
          <div class="ico">{{ strtoupper(substr($p->pro_designation,0,2)) }}</div>
          <div class="n">{{ $p->pro_designation }}</div>
          <div class="p">{{ number_format($p->pro_prix_vente, 0, ',', ' ') }} {{ $entreprise->par_devise }}</div>
          <div class="s">Stock {{ $p->pro_quantite }}</div>
        </div>
      @empty
        <div class="muted">Scannez un produit pour demarrer la vente.</div>
      @endforelse
    </div>
  </div>

  <div>
    <div class="camera" onclick="demarrerCamera()">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="4"/><path d="M8 6l1.5-2h5L16 6"/></svg>
      Activer la camera pour scanner
    </div>
    <div id="zone-camera"></div>
    <div class="cart">
      <div class="h"><span>Panier</span><span id="nb-articles">0 article</span></div>
      <div class="body"><table style="width:100%"><tbody id="lignes-panier"></tbody></table></div>
      <div style="padding:15px 18px;border-top:1px solid #eee">

<label style="font-weight:600;margin-bottom:6px;display:block">
👤 Client
</label>

<select id="client-select"
style="width:100%;padding:10px;border:1px solid #d1d5db;border-radius:8px">

<option value="">Client comptoir</option>

@foreach($clients as $client)
<option value="{{ $client->cli_id }}">
    {{ $client->cli_nom }}
</option>
@endforeach

</select>
<div style="margin-top:10px;text-align:right;">
    <button type="button"
            class="btn btn-primary"
            onclick="ouvrirModalClient()">
        ➕ Nouveau client
    </button>
</div>

</div>
      <div class="pay">
       <label class="sel">
    <input type="radio" name="mode" value="ESPECES" hidden checked>
    💵 Espèces
</label>

<label>
    <input type="radio" name="mode" value="MOBILE_MONEY" hidden>
    📱 Mobile Money
</label>

<label>
    <input type="radio" name="mode" value="VIREMENT" hidden>
    🏦 Virement
</label>

<label>
    <input type="radio" name="mode" value="CARTE" hidden>
    💳 Carte
</label>
      </div>
      <div class="totbox">
        <div class="totline"><span>Total HT</span><span class="mono" id="total-ht">0</span></div>
        <div class="totline"><span>TVA {{ rtrim(rtrim(number_format($entreprise->par_taux_taxe,2,',',''),'0'),',') }} %</span><span class="mono" id="total-tva">0</span></div>
        <div class="totline big"><span>NET A PAYER</span><span class="mono" id="total-vente">0 {{ $entreprise->par_devise }}</span></div>
        <button class="btn btn-gold" style="width:100%;justify-content:center;margin-top:12px;padding:13px" onclick="validerVente()">🧾 Valider la vente et éditer la facture</button>
      </div>
    </div>
  </div>
</div>

<!-- Fenêtre d'ajout d'un client -->
<div id="modalClient" class="modal-client">

    <div class="modal-client-content">

        <div class="modal-header">
            <h3>Nouveau client</h3>

            <button type="button"
                    class="close-modal"
                    onclick="fermerModalClient()">
                ✕
            </button>

        </div>

        <div id="contenu-modal-client">

            <p>Le formulaire sera chargé ici...</p>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
  document.querySelectorAll('.pay label').forEach(l => l.addEventListener('click', () => {
    document.querySelectorAll('.pay label').forEach(x => x.classList.remove('sel'));
    l.classList.add('sel'); l.querySelector('input').checked = true;
  }));
</script>
<script>

function ouvrirModalClient(){

    document.getElementById("modalClient").style.display="block";

    fetch("/clients/modal")

        .then(r => r.text())

        .then(html => {

            document.getElementById("contenu-modal-client").innerHTML = html;

        });

}

function fermerModalClient(){
    document.getElementById("modalClient").style.display="none";
}
</script>
<script>

document.addEventListener("submit", function(e){

    if(e.target.id !== "form-client") return;

    e.preventDefault();

    const form = e.target;

    fetch("/clients",{

        method:"POST",

        headers:{
            "X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content,
            "X-Requested-With":"XMLHttpRequest"
        },

        body:new FormData(form)

    })

    .then(r=>r.json())

    .then(res=>{

        if(!res.success){
            alert("Erreur lors de l'enregistrement.");
            return;
        }

        const select=document.getElementById("client-select");

        const option=document.createElement("option");

        option.value=res.client.cli_id;

        option.text=res.client.cli_nom;

        option.selected=true;

        select.appendChild(option);

        fermerModalClient();

        alert(res.message);

    })

    .catch(err=>{

        console.error(err);

        alert("Une erreur est survenue.");

    });

});

</script>
<script src="https://unpkg.com/html5-qrcode"></script>
<script src="{{ asset('js/scanner.js') }}?v={{ time() }}"></script>
@endpush
