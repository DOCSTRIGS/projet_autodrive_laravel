@php
    $adminMenu = [
        ['label' => 'Dashboard', 'route' => route('admin.dashboard')],
        ['label' => 'Véhicules', 'route' => route('admin.vehicles.index')],
        ['label' => 'Ajouter véhicule', 'route' => route('admin.vehicles.create')],
        ['label' => 'Réservations', 'route' => route('admin.reservations.index')],
        ['label' => 'Utilisateurs', 'route' => route('admin.users.index')],
    ];
@endphp

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - AutoDrive</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .admin-sidebar { width: 220px; background: linear-gradient(180deg,#0b1220 0%, #0f172a 100%); color: #edf2f7; min-height: 100vh; position:relative; }
        .admin-sidebar .brand { padding:22px 20px; border-bottom: 1px solid rgba(255,255,255,0.04); font-weight:800; display:flex; gap:10px; align-items:center; }
        .admin-sidebar nav { padding-top:10px; }
        .admin-sidebar a { display: flex; align-items:center; gap:10px; padding:12px 18px; color: rgba(237,242,247,0.95); text-decoration: none; border-left:4px solid transparent; transition: all .12s ease-in-out; }
        .admin-sidebar a:hover { background: rgba(255,255,255,0.02); transform: translateX(4px); }
        .admin-sidebar a.active { background: rgba(255,255,255,0.04); font-weight:700; border-left-color: #60a5fa; }
        .admin-sidebar svg.icon { width:18px; height:18px; opacity:0.9; }
        .admin-top { background: white; padding: 14px 20px; border-bottom: 1px solid #e6eef8; }
        .admin-logout { position:absolute; bottom:18px; left:18px; right:18px; }
    </style>
</head>
<body style="font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; margin:0;">
    <div style="display:flex;">
        <aside class="admin-sidebar">
            <div class="brand">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 11l2-5h14l2 5v6a2 2 0 0 1-2 2h-2v-3H7v3H5a2 2 0 0 1-2-2v-6z" fill="#60a5fa"/></svg>
                <a href="{{ route('admin.dashboard') }}" style="font-size:1.05rem; font-weight:800; color: inherit;">AutoDrive</a>
            </div>
            <nav>
                @foreach($adminMenu as $item)
                    <a href="{{ $item['route'] }}" class="{{ url()->current() === $item['route'] ? 'active' : '' }}">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="admin-logout">
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" style="width:100%; padding:10px; border-radius:8px; background:#ef4444; color:white; border:none; font-weight:700;">Déconnexion</button>
                </form>
            </div>
        </aside>

        <div style="flex:1;">
            <header class="admin-top">
                <div style="max-width:1200px; margin:0 auto; display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <h2 style="margin:0; font-size:1.25rem; color:#0f172a;">@yield('page-title', 'Tableau de bord')</h2>
                        <p style="margin:0; color:#6b7280; font-size:0.9rem;">@yield('page-subtitle')</p>
                    </div>
                    <div>
                        <!-- place for quick actions -->
                        @yield('top-actions')
                    </div>
                </div>
            </header>

            <main style="padding:24px; max-width:1200px; margin: 0 auto;">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
