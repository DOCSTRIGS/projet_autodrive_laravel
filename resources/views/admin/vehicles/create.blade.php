@extends('layouts.admin')

@section('page-title', 'Ajouter un véhicule')
@section('page-subtitle', 'Formulaire de création')

@section('content')
    <div style="max-width:980px;">
        <div style="background:white; padding:22px; border-radius:12px; box-shadow: 0 6px 28px rgba(2,6,23,0.06);">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px;">
                <div>
                    <h3 style="margin:0; font-size:1.15rem; font-weight:800; color:#0f172a;">Ajouter un véhicule</h3>
                    <p style="margin:4px 0 0; color:#6b7280; font-size:0.95rem;">Remplissez les informations du véhicule.</p>
                </div>
                <div>
                    <a href="{{ route('admin.vehicles.index') }}" style="background:#fff; border:1px solid #e6eef8; padding:8px 12px; border-radius:8px; text-decoration:none; color:#475569;">Retour</a>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-2 text-sm text-red-800">
                    <ul class="list-disc ms-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.vehicles.store') }}" class="grid" style="grid-template-columns: 1fr 320px; gap:20px;">
                @csrf

                <div>
                    <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:12px;">
                        <div>
                            <label style="font-weight:600; color:#334155; font-size:0.9rem;">Marque</label>
                            <input type="text" name="brand" value="{{ old('brand') }}" placeholder="ex: Toyota"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                        </div>
                        <div>
                            <label style="font-weight:600; color:#334155; font-size:0.9rem;">Modèle</label>
                            <input type="text" name="model" value="{{ old('model') }}" placeholder="ex: Corolla"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                        </div>
                    </div>

                    <div style="margin-top:12px; display:flex; gap:12px;">
                        <div style="flex:1;">
                            <label style="font-weight:600; color:#334155; font-size:0.9rem;">Type</label>
                            <input type="text" name="type" value="{{ old('type') }}" placeholder="Luxe, Economique, SUV..."
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                        </div>
                        <div style="width:160px;">
                            <label style="font-weight:600; color:#334155; font-size:0.9rem;">Places</label>
                            <input type="number" name="seats" value="{{ old('seats') ?? 4 }}"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-top:12px;">
                        <div>
                            <label style="font-weight:600; color:#334155; font-size:0.9rem;">Prix / jour</label>
                            <div style="display:flex; gap:6px; align-items:center; margin-top:6px;">
                                <span style="padding:8px 10px; background:#f1f5f9; border:1px solid #e6eef8; border-radius:8px; color:#475569;">€</span>
                                <input type="number" step="0.01" name="price_per_day" value="{{ old('price_per_day') }}"
                                       style="flex:1; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                            </div>
                        </div>

                        <div>
                            <label style="font-weight:600; color:#334155; font-size:0.9rem;">Transmission</label>
                            <input type="text" name="transmission" value="{{ old('transmission') }}" placeholder="Automatique"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                        </div>

                        <div>
                            <label style="font-weight:600; color:#334155; font-size:0.9rem;">Disponible</label>
                            <select name="available" style="margin-top:6px; width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                                <option value="1" {{ old('available', 1) == 1 ? 'selected' : '' }}>Oui</option>
                                <option value="0" {{ old('available') === '0' ? 'selected' : '' }}>Non</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-top:14px;">
                        <label style="font-weight:600; color:#334155; font-size:0.9rem;">Description</label>
                        <textarea name="description" rows="4" style="margin-top:6px; width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">{{ old('description') }}</textarea>
                    </div>

                    <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:18px;">
                        <a href="{{ route('admin.vehicles.index') }}" style="background:#fff; border:1px solid #e6eef8; padding:10px 14px; border-radius:8px; text-decoration:none; color:#475569;">Annuler</a>
                        <button type="submit" style="background:#2563eb; color:#fff; padding:10px 14px; border-radius:8px; border:none; font-weight:700;">Enregistrer</button>
                    </div>
                </div>

                <aside style="background:#fbfdff; border:1px solid #eef2ff; padding:12px; border-radius:10px;">
                    <div style="margin-bottom:10px;">
                        <label style="font-weight:700; color:#334155;">Image (chemin ou URL)</label>
                        <input type="text" name="image" value="{{ old('image') }}" placeholder="images/voitures/tesla.jpg"
                               style="margin-top:8px; width:100%; padding:8px; border:1px solid #e6eef8; border-radius:8px;">
                        <small style="color:#6b7280; display:block; margin-top:6px;">Vous pouvez également uploader plus tard depuis le gestionnaire de médias.</small>
                    </div>

    <div style="max-width:1100px; margin:0 auto;">
        <div style="background:#ffffff; border-radius:12px; padding:28px; box-shadow:0 10px 30px rgba(2,6,23,0.06);">
            <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                <div>
                    <h1 style="margin:0; font-size:1.25rem; font-weight:800; color:#0f172a;">Ajouter un véhicule</h1>
                    <p style="margin:6px 0 0; color:#6b7280;">Design épuré — renseignez les informations principales puis enregistrez.</p>
                </div>
                <div>
                    <a href="{{ route('admin.vehicles.index') }}" style="padding:8px 12px; border-radius:8px; border:1px solid #e6eef8; text-decoration:none; color:#475569; background:#fff;">Retour à la liste</a>
                </div>
            </header>

            @if ($errors->any())
                <div style="background:#fff1f2; border:1px solid #fecaca; padding:12px; border-radius:8px; margin-bottom:12px;">
                    <ul style="margin:0; padding-left:18px; color:#991b1b;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.vehicles.store') }}" style="display:flex; flex-direction:column; gap:16px;">
                @csrf

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                    <div>
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Marque</label>
                        <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Toyota"
                               style="width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Modèle</label>
                        <input type="text" name="model" value="{{ old('model') }}" placeholder="Corolla"
                               style="width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 160px 160px; gap:12px;">
                    <div>
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Type</label>
                        <input type="text" name="type" value="{{ old('type') }}" placeholder="Luxe / Economique / SUV"
                               style="width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Places</label>
                        <input type="number" name="seats" value="{{ old('seats') ?? 4 }}" style="width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Disponible</label>
                        <select name="available" style="width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                            <option value="1" {{ old('available', 1) == 1 ? 'selected' : '' }}>Oui</option>
                            <option value="0" {{ old('available') === '0' ? 'selected' : '' }}>Non</option>
                        </select>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 320px; gap:12px;">
                    <div>
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Prix par jour (€)</label>
                        <input type="number" step="0.01" name="price_per_day" value="{{ old('price_per_day') }}" placeholder="49.99"
                               style="width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">
                    </div>

                    <aside style="background:#fbfdff; border:1px solid #eef2ff; padding:12px; border-radius:8px;">
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:8px;">Image</label>
                        <input type="text" name="image" value="{{ old('image') }}" placeholder="images/voitures/tesla.jpg"
                               style="width:100%; padding:8px; border:1px solid #e6eef8; border-radius:8px;">
                        <div style="height:10px"></div>
                        <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Localisation (opt.)</label>
                        <input type="text" name="latitude" value="{{ old('latitude') }}" placeholder="Latitude" style="width:100%; padding:8px; border:1px solid #e6eef8; border-radius:8px; margin-bottom:6px;">
                        <input type="text" name="longitude" value="{{ old('longitude') }}" placeholder="Longitude" style="width:100%; padding:8px; border:1px solid #e6eef8; border-radius:8px;">
                    </aside>
                </div>

                <div>
                    <label style="display:block; font-weight:700; color:#0f172a; margin-bottom:6px;">Description</label>
                    <textarea name="description" rows="4" style="width:100%; padding:10px; border:1px solid #e6eef8; border-radius:8px;">{{ old('description') }}</textarea>
                </div>

                <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:6px;">
                    <a href="{{ route('admin.vehicles.index') }}" style="padding:10px 14px; border-radius:8px; border:1px solid #e6eef8; text-decoration:none; color:#475569; background:#fff;">Annuler</a>
                    <button type="submit" style="background:#0ea5e9; color:#fff; padding:10px 16px; border-radius:8px; border:none; font-weight:700;">Enregistrer le véhicule</button>
                </div>
            </form>
        </div>
    </div>

@endsection
