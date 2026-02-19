@extends('layouts.admin')

@section('page-title', 'Véhicules')
@section('page-subtitle', 'Gérer vos véhicules')

@section('top-actions')
    <a href="{{ route('admin.vehicles.create') }}" style="background:#fbbf24; padding:8px 12px; border-radius:8px; font-weight:700; color:#0f172a; text-decoration:none;">+ Nouveau véhicule</a>
@endsection

@section('content')
    <div style="background:white; padding:18px; border-radius:10px; box-shadow: 0 4px 18px rgba(2,6,23,0.06);">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px;">
            <form method="GET" action="{{ route('admin.vehicles.index') }}" style="display:flex; gap:8px; align-items:center;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher marque ou modèle" style="padding:8px 10px; border:1px solid #e6eef8; border-radius:8px; width:300px;">
                <select name="type" style="padding:8px 10px; border:1px solid #e6eef8; border-radius:8px;">
                    <option value="">Tous types</option>
                    @foreach($types as $t)
                        <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
                <button type="submit" style="background:#1d4ed8; color:white; padding:8px 12px; border-radius:8px; border:none; font-weight:700;">Rechercher</button>
                <a href="{{ route('admin.vehicles.export', request()->only(['q','type'])) }}" style="background:#0ea5e9; color:white; padding:8px 12px; border-radius:8px; text-decoration:none; font-weight:700; margin-left:8px;">Exporter CSV</a>
            </form>

            <div style="margin-left:auto;">
                <!-- additional quick actions could go here -->
            </div>
        </div>

        @if($vehicles->isEmpty())
            <p class="text-gray-500">Aucun véhicule pour le moment.</p>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                    <thead style="background:#f8fafc; color:#475569; text-align:left;">
                        <tr>
                            <th style="padding:12px;">#</th>
                            <th style="padding:12px;">Marque / Modèle</th>
                            <th style="padding:12px;">Type</th>
                            <th style="padding:12px;">Prix/jour</th>
                            <th style="padding:12px;">Transmission</th>
                            <th style="padding:12px;">Dispo</th>
                            <th style="padding:12px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicles as $v)
                            <tr style="border-top:1px solid #eef2f7;">
                                <td style="padding:12px;">{{ $v->id }}</td>
                                <td style="padding:12px;">{{ $v->brand }} {{ $v->model }}</td>
                                <td style="padding:12px;">{{ $v->type }}</td>
                                <td style="padding:12px;">{{ $v->price_per_day }} €</td>
                                <td style="padding:12px;">{{ $v->transmission }}</td>
                                <td style="padding:12px;">
                                    @if($v->available)
                                        <span style="background:#d1fae5; color:#047857; padding:4px 10px; border-radius:999px; font-weight:600;">Oui</span>
                                    @else
                                        <span style="background:#fee2e2; color:#991b1b; padding:4px 10px; border-radius:999px; font-weight:600;">Non</span>
                                    @endif
                                </td>
                                <td style="padding:12px;">
                                    <a href="{{ route('admin.vehicles.edit', $v) }}" style="background:#f59e0b; color:#000; padding:8px 10px; border-radius:8px; text-decoration:none; font-weight:700; margin-right:8px;">Éditer</a>
                                    <form method="POST" action="{{ route('admin.vehicles.destroy', $v) }}" style="display:inline;" onsubmit="return confirm('Supprimer ce véhicule ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="background:#ef4444; color:#fff; padding:8px 10px; border-radius:8px; border:none; font-weight:700;">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
