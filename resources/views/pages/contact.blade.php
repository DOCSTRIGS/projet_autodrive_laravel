@extends('layouts.site')

@section('title', 'Contact – AutoDrive')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-6" style="background: linear-gradient(135deg,#f3f6ff 0%, #ffffff 100%);">
                        <div class="p-4 h-100 d-flex flex-column justify-content-center align-items-start">
                            <h2 class="fw-bold mb-2">Contactez‑nous</h2>
                            <p class="text-muted mb-3">Une question sur une réservation ou un véhicule ? Envoyez‑nous un message, nous vous répondrons rapidement.</p>

                            <div class="mt-3 w-100">
                                <div class="mb-2">
                                    <strong>AutoDrive</strong>
                                </div>
                                <div class="mb-1 text-muted">Email : <a href="mailto:josephettoh78@gmail.com">josephettoh78@gmail.com</a></div>
                                <div class="mb-1 text-muted">Tél : <a href="tel:+22899136812">+228 99 13 68 12</a></div>
                                <div class="mt-3">
                                    <small class="text-muted">Horaires : Lun‑Ven 09:00‑18:00</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 bg-white">
                        <div class="p-4">
                            @if (session('status'))
                                <div class="alert alert-success">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <form action="{{ route('contact.send') }}" method="POST" novalidate>
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Nom complet</label>
                                    <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" placeholder="Votre nom" value="{{ old('name') }}">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Adresse email</label>
                                    <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="vous@email.com" value="{{ old('email') }}">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Sujet</label>
                                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Objet du message" value="{{ old('subject') }}">
                                    @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Message</label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5" placeholder="Votre message">{{ old('message') }}</textarea>
                                    @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">Envoyer le message</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
