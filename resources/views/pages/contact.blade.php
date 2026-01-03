@extends('layouts.site')

@section('title', 'Contact – AutoDrive')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-3">Contactez‑nous</h1>
    <p class="text-muted mb-4">
        Une question sur une réservation ou un véhicule ? Envoyez‑nous un message.
    </p>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-6">
            <form action="{{ route('contact.send') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nom complet</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Votre nom"
                        value="{{ old('name') }}"
                    >
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Adresse email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="vous@email.com"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea
                        name="message"
                        class="form-control @error('message') is-invalid @enderror"
                        rows="4"
                        placeholder="Votre message"
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Envoyer
                </button>
            </form>
        </div>

        <div class="col-md-6">
            <h2 class="h6 fw-bold mb-2">Infos pratiques</h2>
            <p class="mb-1">AutoDrive – Service de location de véhicules</p>
            <p class="mb-1">Email : josephettoh78@gmail.com</p>
            <p class="mb-1">Téléphone : +228 99 13 68 12</p>
        </div>
    </div>
</div>
@endsection
