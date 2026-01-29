@extends('layouts.site')

@section('title', $vehicle->brand . ' ' . $vehicle->model . ' - AutoDrive')

@section('content')

<style>
    .fx-wrapper {
        background:#f9fafb;
        border-radius:16px;
        padding:24px 20px 28px;
        border:1px solid #e5e7eb;
    }
    .fx-shell { position:relative; z-index:1; }
    .fx-tag {
        border-radius:999px;
        padding:4px 12px;
        font-size:.78rem;
        border:1px solid #e5e7eb;
        background:#ffffff;
        display:inline-flex;
        align-items:center;
        gap:6px;
        color:#4b5563;
    }
    .fx-card {
        border-radius:12px;
        background:#ffffff;
        box-shadow:0 8px 20px rgba(15,23,42,0.05);
        border:1px solid #e5e7eb;
    }
    .fx-form-card {
        border-radius:12px;
        background:#111827;
        color:#e5e7eb;
        box-shadow:0 12px 30px rgba(15,23,42,0.4);
        border:1px solid #1f2937;
    }
    /* Make native date picker icon visible on dark backgrounds (WebKit/Blink) */
    .fx-form-card input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1) brightness(2) contrast(1);
    }
    /* Fallback for other engines: increase contrast of input text and provide a white background for the indicator area */
    .fx-form-card input[type="date"] {
        color: #ffffff;
    }
</style>

<div class="fx-wrapper mb-4">
    <div class="fx-shell">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="fx-tag text-uppercase" style="letter-spacing:.18em;">
                        AutoDrive
                    </span>
                    <span class="fx-tag">
                        <span style="width:8px;height:8px;border-radius:999px;background:#22c55e;"></span>
                        {{ strtoupper($vehicle->type) }}
                    </span>
                </div>
                <h1 class="mb-2" style="font-size:2.1rem; font-weight:800; color:#0f172a;">
                    {{ $vehicle->brand }} {{ $vehicle->model }}
                </h1>
                <p class="mb-0" style="font-size:0.9rem; color:#4b5563;">
                    {{ $vehicle->seats }} passagers · 4 portes · {{ $vehicle->transmission }}
                </p>
            </div>
            <div class="text-end">
                <div style="font-size:0.85rem; color:#6b7280;">À partir de</div>
                <div style="font-size:2.2rem; font-weight:800; color:#111827;">
                    {{ number_format(\App\Support\Currency::eurToXof($vehicle->price_per_day), 0, ',', ' ') }} XOF
                </div>
                <div style="font-size:0.85rem; color:#6b7280;">par jour</div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="row g-4 align-items-start">
            <!-- GAUCHE : VOITURE -->
            <div class="col-lg-7">
                <div class="fx-card mb-3">
                    <div class="ratio ratio-16x9" style="border-radius:12px; background:#f3f4f6;">
                                @php
                                   $thumb = \Illuminate\Support\Str::replaceLast('.', '_thumb.', $vehicle->image);
                                @endphp
                                <img src="{{ asset( file_exists(public_path($thumb)) ? $thumb : $vehicle->image ) }}"
                                    class="w-100 h-100"
                                    loading="lazy"
                                    style="object-fit:contain; padding:20px;"
                                    alt="{{ $vehicle->brand }} {{ $vehicle->model }}">
                    </div>
                </div>

                <div class="fx-card p-3">
                    <div class="d-flex flex-wrap justify-content-between gap-3">
                        <div>
                            <p class="mb-1 text-uppercase"
                               style="font-size:0.78rem; letter-spacing:.08em; color:#9ca3af;">
                                Détails du véhicule
                            </p>
                            <p class="mb-1" style="font-size:1rem; font-weight:600; color:#111827;">
                                {{ $vehicle->brand }} {{ $vehicle->model }} · {{ $vehicle->type }}
                            </p>
                            <p class="mb-0" style="font-size:0.88rem; color:#6b7280;">
                                Parfait pour vos déplacements quotidiens comme pour les escapades du week‑end,
                                avec un bon niveau de confort.
                            </p>
                        </div>
                        <div class="small d-flex flex-column justify-content-center" style="color:#6b7280;">
                            <span>• Assurance de base incluse</span>
                            <span>• Assistance 24/7</span>
                            <span>• Processus de prise en charge simplifié</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DROITE : FORMULAIRE -->
            <div class="col-lg-5">
                <div class="fx-form-card p-4">
                    <h2 class="mb-3 text-center" style="font-weight:700; font-size:1.35rem;">
                        Réserver ce véhicule
                    </h2>

                    @if(session('success'))
                        <div class="alert alert-success py-2 mb-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger py-2 mb-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li class="small">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reservations.store', $vehicle) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nom complet</label>
                            <input type="text"
                                   name="full_name"
                                   class="form-control form-control-sm border-0"
                                   style="background:#020617; color:#e5e7eb;"
                                   placeholder="Jean Dupont"
                                   value="{{ old('full_name') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-sm border-0"
                                   style="background:#020617; color:#e5e7eb;"
                                   placeholder="jean@email.com"
                                   value="{{ old('email', auth()->user()->email ?? '') }}"
                                   @if(auth()->check()) readonly @endif
                                   required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Date de début</label>
                                <input type="date"
                                       name="start_date"
                                       class="form-control form-control-sm border-0"
                                       style="background:#020617; color:#e5e7eb;"
                                       value="{{ old('start_date') }}"
                                       required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Date de fin</label>
                                <input type="date"
                                       name="end_date"
                                       class="form-control form-control-sm border-0"
                                       style="background:#020617; color:#e5e7eb;"
                                       value="{{ old('end_date') }}"
                                       required>
                            </div>
                        </div>

                        <!-- Nombre de jours + total estimé -->
                        <div class="mb-3 small">
                            <div class="d-flex justify-content-between">
                                <span>Nombre de jours :</span>
                                <span id="days-count">0</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Total estimé :</span>
                                <span id="total-price">{{ number_format(\App\Support\Currency::eurToXof($vehicle->price_per_day), 0, ',', ' ') }} XOF</span>
                            </div>
                        </div>

                        <button type="submit"
                                class="btn w-100 mb-3"
                                style="font-weight:600; padding:10px; font-size:1rem; border-radius:999px;
                                       background:#3b82f6; border:none; color:#f9fafb;">
                            Envoyer ma demande
                        </button>

                        <div class="mt-2 p-3 rounded"
                             style="background:#020617; border:1px solid #4b5563; font-size:.85rem; color:#e5e7eb;">
                            <p class="mb-1">
                                Aucun paiement en ligne n’est prélevé immédiatement.
                            </p>
                            <p class="mb-0">
                                Un administrateur examinera votre demande et vous recevrez une confirmation par email.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pricePerDay = {{ \App\Support\Currency::eurToXof($vehicle->price_per_day) }};
    const startInput = document.querySelector('input[name="start_date"]');
    const endInput = document.querySelector('input[name="end_date"]');
    const daysSpan = document.getElementById('days-count');
    const totalSpan = document.getElementById('total-price');

    function updateTotal() {
        const start = startInput.value ? new Date(startInput.value) : null;
        const end = endInput.value ? new Date(endInput.value) : null;

        if (!start || !end || end < start) {
            daysSpan.textContent = '0';
            totalSpan.textContent = pricePerDay.toLocaleString('fr-FR') + ' XOF';
            return;
        }

        const diffMs = end - start;
        const days = Math.ceil(diffMs / (1000 * 60 * 60 * 24)) || 1;

        daysSpan.textContent = days;
        totalSpan.textContent = (days * pricePerDay).toLocaleString('fr-FR') + ' XOF';
    }

    startInput.addEventListener('change', updateTotal);
    endInput.addEventListener('change', updateTotal);

    // AJAX submit to avoid full page reloads and speed up UX
    const form = document.querySelector('form[action]');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            const url = form.action;
            const formData = new FormData(form);

            // Retrieve CSRF token from hidden input
            const csrf = formData.get('_token');

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: formData
            })
            .then(async (res) => {
                if (res.ok) return res.json();
                const err = await res.json().catch(()=>({}));
                throw err;
            })
            .then((data) => {
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    window.location.reload();
                }
            })
            .catch((err) => {
                // show simple errors area
                let html = '';
                if (err && err.errors) {
                    html = '<div class="alert alert-danger py-2 mb-3"><ul class="mb-0">';
                    Object.values(err.errors).forEach(arr => {
                        arr.forEach(msg => html += '<li class="small">'+msg+'</li>');
                    });
                    html += '</ul></div>';
                } else if (err && err.message) {
                    html = '<div class="alert alert-danger py-2 mb-3">'+err.message+'</div>';
                } else {
                    html = '<div class="alert alert-danger py-2 mb-3">Une erreur est survenue.</div>';
                }

                const existing = form.querySelector('.alert');
                if (existing) existing.remove();
                form.insertAdjacentHTML('afterbegin', html);
            })
            .finally(()=>{
                if (submitBtn) submitBtn.disabled = false;
            });
        });
    }
});
</script>

@endsection
