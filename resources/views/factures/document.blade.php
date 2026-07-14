{{--
  Document de facture (destine a l'impression et a l'export PDF via DomPDF).
  Le modele affiche est celui choisi dans la configuration de l'entreprise
  ($entreprise->par_modele_facture). Toutes les informations d'entete proviennent
  de la fiche entreprise : le meme code sert donc a toutes les entreprises clientes.
--}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>{{ $facture->fac_numero }}</title>
@if(request()->routeIs('factures.pdf'))
    <link rel="stylesheet" href="{{ public_path('css/facture.css') }}">
@else
    <link rel="stylesheet" href="{{ asset('css/facture.css') }}">
@endif
</head>
<body>
  @php $modele = $entreprise->par_modele_facture ?? 'classique'; @endphp
  @include('factures.templates.' . (in_array($modele, ['classique','moderne','epure','recu']) ? $modele : 'classique'))
</body>
</html>
