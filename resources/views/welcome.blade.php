@extends('layouts.site')

@section('title', 'AutoDrive - Location de Véhicules Premium')

@section('content')
<style>
.hero-white {
    background: white;
    min-height: 90vh;
    display: flex;
    align-items: center;
    padding: 0 20px;
}

.hero-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.hero-title {
    font-size: clamp(3rem, 6vw, 4.2rem);
    font-weight: 900;
    margin-bottom: 20px;
    line-height: 1.1;
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: clamp(1.2rem, 2vw, 1.4rem);
    color: #4b5563;
    margin-bottom: 40px;
    line-height: 1.6;
    font-weight: 500;
}

.btn-pro {
    padding: 16px 42px;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 12px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-main {
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    color: white;
    box-shadow: 0 8px 25px rgba(30,64,175,0.3);
}

.btn-main:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(30,64,175,0.4);
}

.hero-car {
    position: relative;
}

.hero-car img {
    width: 100%;
    height: 480px;
    object-fit: cover;
    border-radius: 24px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.15);
    border: 8px solid white;
}

.car-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
}

@media (max-width: 768px) {
    .hero-container {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
    }
    .hero-car img {
        height: 350px;
    }
}
</style>

<!-- HERO FOND BLANC UNIQUEMENT -->
<section class="hero-white">
    <div class="hero-container">
        <!-- TEXTE GAUCHE -->
        <div>
            <h1 class="hero-title">Location Premium</h1>
            <p class="hero-subtitle">
                <strong>1 250+</strong> véhicules haut de gamme<br>
                Meilleurs prix • Service 24/7 • Assurance incluse
            </p>
            <a href="{{ route('vehicles.index') }}" class="btn-pro btn-main">
                Voir les voitures
            </a>
        </div>
        
        <!-- VOITURE DROITE -->
        <div class="hero-car">
            <img src="/images/vehicles/acl.jpg" alt="Audi ACL Premium">
            <div class="car-badge">Premium</div>
        </div>
    </div>
</section>
@endsection
