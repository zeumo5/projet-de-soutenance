/*
 * Module de vente automatique par code-barres pour StockFactPME.
 * Deux modes sont pris en charge :
 *   1. La douchette (lecteur USB) qui se comporte comme un clavier et termine par "Entree".
 *   2. La camera, via la bibliotheque html5-qrcode.
 * Chaque code lu interroge le serveur, puis le produit est ajoute au panier
 * et sa quantite est deduite a la validation de la vente.
 */

const panier = [];

// 1. Lecture par douchette : on capte la saisie rapide terminee par "Entree"
let tampon = "";
document.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && tampon.length > 0) {
        rechercherProduit(tampon.trim());
        tampon = "";
    } else if (e.key.length === 1) {
        tampon += e.key;
    }
});

// 2. Lecture par camera (optionnelle)
function demarrerCamera() {
    const lecteur = new Html5Qrcode("zone-camera");
    lecteur.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        (codeLu) => rechercherProduit(codeLu)
    );
}

// Interrogation du serveur : recherche du produit par code-barres
function rechercherProduit(codeBarre) {
    fetch("/produits/scan", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ code_barre: codeBarre }),
    })
    .then((r) => r.json())
    .then((p) => {
        if (!p.trouve) {
            alert("Produit inconnu : " + codeBarre);
            return;
        }
        ajouterAuPanier(p);
    });
} 
// Ajout d'un produit depuis un clic sur une carte
function ajouterProduitDepuisCarte(pro_id, designation, prix_vente) {

    ajouterAuPanier({
        pro_id: pro_id,
        designation: designation,
        prix_vente: prix_vente
    });

}

// Ajout au panier (ou increment si deja present)
function ajouterAuPanier(produit) {
    const existant = panier.find((l) => l.pro_id === produit.pro_id);
    if (existant) {
        existant.quantite += 1;
    } else {
       panier.push({
    pro_id: produit.pro_id,
    designation: produit.designation,
    prix: produit.prix_vente,
    quantite: 1,
    remise: 0
});
    }
    rafraichirPanier();
}

// Augmenter la quantité
function augmenterQuantite(pro_id) {
    const produit = panier.find(p => p.pro_id === pro_id);

    if (produit) {
        produit.quantite++;
        rafraichirPanier();
    }
}

// Diminuer la quantité
function diminuerQuantite(pro_id) {
    const produit = panier.find(p => p.pro_id === pro_id);

    if (!produit) return;

    produit.quantite--;

    if (produit.quantite <= 0) {
        supprimerProduit(pro_id);
    } else {
        rafraichirPanier();
    }
}

// Supprimer complètement un produit
function supprimerProduit(pro_id) {

    const index = panier.findIndex(p => p.pro_id === pro_id);

    if (index !== -1) {
        panier.splice(index,1);
        rafraichirPanier();
    }

}
function appliquerRemise(pro_id){

    const produit = panier.find(p => p.pro_id === pro_id);

    if(!produit) return;

    let remise = prompt(
         "Entrez la remise (%)",
        produit.remise || 0
    );

    if(remise === null) return;

    remise = parseFloat(remise);

    if (isNaN(remise) || remise < 0 || remise > 100) {
    alert("La remise doit être comprise entre 0 % et 100 %.");
    return;
}

    produit.remise = remise;

    rafraichirPanier();

}

function rafraichirPanier() {

    const corps = document.getElementById("lignes-panier");

    let total = 0;
    let nbArticles = 0;

    corps.innerHTML = "";

    panier.forEach((l) => {

        const montantBrut = l.prix * l.quantite;

const remise = l.remise || 0;

const montantRemise = montantBrut * (remise / 100);

const sousTotal = montantBrut - montantRemise;

total += sousTotal;
        nbArticles += l.quantite;

       corps.innerHTML += `
<tr>

<td>${l.designation}</td>

<td>

<div class="qte-box">

<button class="qte-btn moins"
onclick="diminuerQuantite(${l.pro_id})">
−
</button>

<span class="qte-valeur">
${l.quantite}
</span>

<button class="qte-btn plus"
onclick="augmenterQuantite(${l.pro_id})">
+
</button>

</div>

</td>

<td>${l.prix.toLocaleString()} FCFA</td>

<td>

${sousTotal.toLocaleString()} FCFA

${remise > 0
    ? `<br><small style="color:#dc2626">Remise : ${remise} % </small>`
    : ""}

</td>

<td>

<button class="delete-btn"
onclick="supprimerProduit(${l.pro_id})"
title="Supprimer">
🗑️
</button>

<br><br>

<button class="btn-remise"
onclick="appliquerRemise(${l.pro_id})"
title="Réduction">
🏷️
</button>

</td>

</tr>
`;
    });

    // Taux de TVA récupéré depuis la page
    const taux = 19.25;

    const ht = total / (1 + taux / 100);
    const tva = total - ht;

    document.getElementById("nb-articles").textContent =
        nbArticles + " article(s)";

    document.getElementById("total-ht").textContent =
        Math.round(ht).toLocaleString();

    document.getElementById("total-tva").textContent =
        Math.round(tva).toLocaleString();

    document.getElementById("total-vente").textContent =
        total.toLocaleString() + " FCFA";
}

// Validation : envoi de la vente au serveur (le stock est deduit cote serveur)
function validerVente() {

    if (panier.length === 0) {
        alert("Le panier est vide.");
        return;
    }

    const bouton = document.querySelector(".btn-gold");

    bouton.disabled = true;
    bouton.textContent = "Validation en cours...";

    fetch("/ventes", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({

cli_id: document.getElementById("client-select").value || null,
            mode_paiement: document.querySelector('input[name="mode"]:checked').value,

            lignes: panier.map((l) => ({
    pro_id: l.pro_id,
    quantite: l.quantite,
    remise: l.remise || 0
}))

        })
    })

    .then((r) => r.json())

    .then((res) => {

        alert(res.message + "\nFacture : " + res.facture);

        panier.length = 0;

        rafraichirPanier();

        window.location.href = "/factures/" + res.facture_id;

    })

    .catch((err) => {

        console.error(err);

        alert("Erreur lors de l'enregistrement de la vente.");

        bouton.disabled = false;

        bouton.textContent = "Valider la vente et editer la facture";

    });

}