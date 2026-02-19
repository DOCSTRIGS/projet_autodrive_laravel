@extends('layouts.admin')

@section('page-title', 'Utilisateurs')
@section('page-subtitle', 'Gestion des comptes')

@section('content')
    <div style="background:white; padding:18px; border-radius:10px; box-shadow: 0 4px 18px rgba(2,6,23,0.06);">
        <h3 style="margin-top:0; margin-bottom:12px;">Liste des utilisateurs</h3>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                <thead style="background:#f8fafc; color:#475569; text-align:left;">
                    <tr>
                        <th style="padding:12px;">#</th>
                        <th style="padding:12px;">Nom</th>
                        <th style="padding:12px;">Email</th>
                        <th style="padding:12px;">Admin ?</th>
                        <th style="padding:12px;">Créé le</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr style="border-top:1px solid #eef2f7;">
                            <td style="padding:12px;">{{ $u->id }}</td>
                            <td style="padding:12px;">{{ $u->name }}</td>
                            <td style="padding:12px;">{{ $u->email }}</td>
                            <td style="padding:12px;">{{ $u->is_admin ? 'Oui' : 'Non' }}</td>
                            <td style="padding:12px;">{{ $u->created_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
