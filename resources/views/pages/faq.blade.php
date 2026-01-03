@extends('layouts.site')

@section('title', 'FAQ – AutoDrive')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-3">FAQ – Questions fréquentes</h1>
    <p class="text-muted mb-4">
        Voici les réponses aux questions les plus souvent posées sur AutoDrive.
    </p>

    <div class="mb-3">
        <h2 class="h6 fw-bold">Comment réserver un véhicule ?</h2>
        <p class="mb-2">
            Choisissez un véhicule dans le catalogue, puis remplissez le formulaire
            de réservation sur la fiche du véhicule.
        </p>
    </div>

    <div class="mb-3">
        <h2 class="h6 fw-bold">Le paiement est‑il en ligne ?</h2>
        <p class="mb-2">
            Dans cette version de démonstration, aucune carte n’est débitée en ligne.
            Votre demande est d’abord validée par un administrateur.
        </p>
    </div>

    <div class="mb-3">
        <h2 class="h6 fw-bold">Comment savoir si mon véhicule est confirmé ?</h2>
        <p class="mb-2">
            Après validation, votre réservation passe au statut « confirmée » côté administrateur
            et vous recevez une notification (dans un vrai projet : email).
        </p>
    </div>
</div>
@endsection
