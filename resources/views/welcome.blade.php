@extends('layouts.site')



@section('title', 'AutoDrive - Location de Véhicules Premium')

@section('content')

<!-- HERO SECTION PRINCIPALE -->
<section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 100px 20px; border-radius: 15px; text-align: center; margin-bottom: 60px; position: relative; overflow: hidden;">
    <div style="position: absolute; top: -50px; right: -50px; opacity: 0.1; font-size: 300px;">🚗</div>
    <h1 style="font-size: 3.5em; font-weight: bold; margin-bottom: 20px; position: relative; z-index: 1;">Bienvenue chez AutoDrive</h1>
    <p style="font-size: 1.5em; margin-bottom: 40px; opacity: 0.95; position: relative; z-index: 1;">Trouvez la voiture parfaite pour votre prochain voyage</p>
    <a href="{{ route('vehicles.index') }}" class="btn btn-light btn-lg" style="font-weight: 600; padding: 15px 40px; font-size: 1.1em;">Voir Nos Véhicules</a>
</section>

<!-- SECTION STATS -->
<section class="mb-5" style="background: white; padding: 50px 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
    <h2 class="text-center mb-5" style="font-size: 2.2em; font-weight: bold;">AutoDrive en Chiffres</h2>
    <div class="row g-4">
        <div class="col-md-3 text-center">
            <div style="font-size: 2.8em; font-weight: bold; color: #667eea; margin-bottom: 10px;">1,250+</div>
            <p style="color: #666; font-size: 1.1em; font-weight: 500;">Véhicules Disponibles</p>
        </div>
        <div class="col-md-3 text-center">
            <div style="font-size: 2.8em; font-weight: bold; color: #667eea; margin-bottom: 10px;">50,000+</div>
            <p style="color: #666; font-size: 1.1em; font-weight: 500;">Clients Satisfaits</p>
        </div>
        <div class="col-md-3 text-center">
            <div style="font-size: 2.8em; font-weight: bold; color: #667eea; margin-bottom: 10px;">2M+</div>
            <p style="color: #666; font-size: 1.1em; font-weight: 500;">Km Parcourus</p>
        </div>
        <div class="col-md-3 text-center">
            <div style="font-size: 2.8em; font-weight: bold; color: #667eea; margin-bottom: 10px;">12</div>
            <p style="color: #666; font-size: 1.1em; font-weight: 500;">Années d'Expérience</p>
        </div>
    </div>
</section>

<!-- SECTION PROCESSUS EN 4 ÉTAPES -->
<section class="mb-5">
    <h2 class="text-center mb-5" style="font-size: 2.2em; font-weight: bold;">Comment Réserver ?</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8em; font-weight: bold; margin: 0 auto 20px;">1</div>
                <h4 style="font-weight: bold; margin-bottom: 10px;">Parcourez</h4>
                <p style="color: #666; font-size: 0.95em;">Explorez notre large sélection de véhicules</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8em; font-weight: bold; margin: 0 auto 20px;">2</div>
                <h4 style="font-weight: bold; margin-bottom: 10px;">Comparez</h4>
                <p style="color: #666; font-size: 0.95em;">Comparez les prix et les caractéristiques</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8em; font-weight: bold; margin: 0 auto 20px;">3</div>
                <h4 style="font-weight: bold; margin-bottom: 10px;">Réservez</h4>
                <p style="color: #666; font-size: 0.95em;">Effectuez votre réservation en quelques clics</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8em; font-weight: bold; margin: 0 auto 20px;">4</div>
                <h4 style="font-weight: bold; margin-bottom: 10px;">Profitez</h4>
                <p style="color: #666; font-size: 0.95em;">Récupérez votre voiture et partez</p>
            </div>
        </div>
    </div>
</section>

<!-- FLEX WRAPPERS SECTION -->
<section class="mb-5">
    <h2 class="text-center mb-4" style="font-size: 1.8em; font-weight: 700;">Découvrez nos highlights</h2>
    <div class="flex-row-container">
        <div class="wrapper-column">
            <div class="card-tile">
                <h4>Confort Premium</h4>
                <p>Nos véhicules sont entretenus et offrent un confort incomparable pour vos trajets.</p>
            </div>
            <div class="card-tile">
                <h4>Assistance 24/7</h4>
                <p>Notre équipe est disponible 24/7 pour répondre à vos questions et urgences.</p>
            </div>
        </div>
        <div class="wrapper-column">
            <div class="card-tile">
                <h4>Réactivité & Simplicité</h4>
                <p>Réservez en quelques clics et profitez d’un service rapide et transparent.</p>
            </div>
            <div class="card-tile">
                <h4>Économies garanties</h4>
                <p>Des tarifs compétitifs et des offres spéciales pour tous types d’utilisateurs.</p>
            </div>
        </div>
        <div class="wrapper-column">
            <div class="card-tile">
                <h4>Large choix</h4>
                <p>Des voitures économiques aux véhicules premium : trouvez celui qu’il vous faut.</p>
            </div>
            <div class="card-tile">
                <h4>Sécurité</h4>
                <p>Conduisez en toute sérénité grâce à nos contrôles et assurances incluses.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION TESTIMONIALS -->
<section class="mb-5" style="background: white; padding: 50px 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
    <h2 class="text-center mb-5" style="font-size: 2.2em; font-weight: bold;">Avis de Nos Clients</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div style="padding: 25px; border-radius: 10px; background: #f8f9fa; border-left: 4px solid #667eea;">
                <div style="margin-bottom: 15px;">
                    <span style="color: #ffc107;">⭐⭐⭐⭐⭐</span>
                </div>
                <p style="color: #666; font-style: italic; margin-bottom: 15px;">"Excellent service, voiture en parfait état. Je recommande vivement AutoDrive !"</p>
                <p style="font-weight: bold; color: #333;">— Marie Dupont</p>
                <p style="color: #999; font-size: 0.9em;">Bordeaux, France</p>
            </div>
        </div>
        <div class="col-md-4">
            <div style="padding: 25px; border-radius: 10px; background: #f8f9fa; border-left: 4px solid #667eea;">
                <div style="margin-bottom: 15px;">
                    <span style="color: #ffc107;">⭐⭐⭐⭐⭐</span>
                </div>
                <p style="color: #666; font-style: italic; margin-bottom: 15px;">"Processus de réservation simple et rapide. Équipe très professionnelle."</p>
                <p style="font-weight: bold; color: #333;">— Jean Martin</p>
                <p style="color: #999; font-size: 0.9em;">Lyon, France</p>
            </div>
        </div>
        <div class="col-md-4">
            <div style="padding: 25px; border-radius: 10px; background: #f8f9fa; border-left: 4px solid #667eea;">
                <div style="margin-bottom: 15px;">
                    <span style="color: #ffc107;">⭐⭐⭐⭐⭐</span>
                </div>
                <p style="color: #666; font-style: italic; margin-bottom: 15px;">"Les meilleurs prix en ville avec une qualité impeccable. Je reviens !"</p>
                <p style="font-weight: bold; color: #333;">— Sophie Bernard</p>
                <p style="color: #999; font-size: 0.9em;">Marseille, France</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION FAQ -->
<section class="mb-5">
    <h2 class="text-center mb-5" style="font-size: 2.2em; font-weight: bold;">Questions Fréquemment Posées</h2>
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="accordion" id="faqAccordion">
                <!-- FAQ 1 -->
                <div class="accordion-item" style="background: white; border: 1px solid #ddd; margin-bottom: 15px; border-radius: 10px;">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" style="background: white; font-weight: 600;">
                            Quel est l'âge minimum pour louer une voiture ?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            L'âge minimum requis est de 21 ans avec un permis de conduire valide depuis au moins 3 ans.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ 2 -->
                <div class="accordion-item" style="background: white; border: 1px solid #ddd; margin-bottom: 15px; border-radius: 10px;">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" style="background: white; font-weight: 600;">
                            L'assurance est-elle incluse dans le prix ?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Oui, une assurance complète est incluse dans tous nos tarifs. Vous êtes couvert en cas de sinistre.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ 3 -->
                <div class="accordion-item" style="background: white; border: 1px solid #ddd; margin-bottom: 15px; border-radius: 10px;">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" style="background: white; font-weight: 600;">
                            Puis-je annuler ma réservation gratuitement ?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Oui, vous pouvez annuler gratuitement jusqu'à 48 heures avant la date de location.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ 4 -->
                <div class="accordion-item" style="background: white; border: 1px solid #ddd; margin-bottom: 15px; border-radius: 10px;">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" style="background: white; font-weight: 600;">
                            Quels documents ai-je besoin pour louer une voiture ?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Vous aurez besoin de : permis de conduire valide, pièce d'identité, et un moyen de paiement (carte bancaire).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 20px; border-radius: 15px; text-align: center;">
    <h2 style="font-size: 2.5em; font-weight: bold; margin-bottom: 15px;">Prêt à Réserver ?</h2>
    <p style="font-size: 1.2em; margin-bottom: 30px; opacity: 0.95;">Découvrez nos offres spéciales et réservez maintenant</p>
    <a href="{{ route('vehicles.index') }}" class="btn btn-light btn-lg" style="font-weight: 600; padding: 15px 40px; font-size: 1.1em;">Voir les Offres</a>
</section>

@endsection
