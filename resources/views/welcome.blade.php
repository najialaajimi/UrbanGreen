@extends('layouts.app')

@section('title', 'Accueil - UrbanGreen')

@section('content')
<div class="row align-items-center min-vh-75">
    <div class="col-lg-6">
        <h1 class="display-4 fw-bold text-success mb-4">
            UrbanGreen
            <i class="fas fa-leaf ms-2"></i>
        </h1>
        <p class="lead mb-4">
            Rejoignez le mouvement pour végétaliser nos villes et améliorer la qualité de vie urbaine. 
            Ensemble, créons des espaces verts accessibles à tous.
        </p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <a href="{{ route('register') }}" class="btn btn-success btn-lg px-4 me-md-2">
                <i class="fas fa-user-plus me-2"></i>Rejoindre le mouvement
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-success btn-lg px-4">
                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
            </a>
        </div>
    </div>
    <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
             alt="Ville verte" class="img-fluid rounded shadow">
    </div>
</div>

<!-- Features Section -->
<div class="row mt-5 pt-5">
    <div class="col-12 text-center mb-5">
        <h2 class="fw-bold">Comment ça marche ?</h2>
        <p class="text-muted">Rejoignez notre communauté et participez à la transformation verte de votre ville</p>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center border-0">
            <div class="card-body">
                <div class="feature-icon bg-success bg-opacity-10 text-success rounded-circle p-3 mb-3 mx-auto" style="width: 80px; height: 80px;">
                    <i class="fas fa-lightbulb fa-2x"></i>
                </div>
                <h5 class="card-title">Proposez des projets</h5>
                <p class="card-text text-muted">
                    Soumettez vos idées pour végétaliser les espaces publics de votre quartier.
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center border-0">
            <div class="card-body">
                <div class="feature-icon bg-success bg-opacity-10 text-success rounded-circle p-3 mb-3 mx-auto" style="width: 80px; height: 80px;">
                    <i class="fas fa-hands-helping fa-2x"></i>
                </div>
                <h5 class="card-title">Collaborez</h5>
                <p class="card-text text-muted">
                    Travaillez main dans la main avec des associations et autres citoyens passionnés.
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center border-0">
            <div class="card-body">
                <div class="feature-icon bg-success bg-opacity-10 text-success rounded-circle p-3 mb-3 mx-auto" style="width: 80px; height: 80px;">
                    <i class="fas fa-seedling fa-2x"></i>
                </div>
                <h5 class="card-title">Plantez</h5>
                <p class="card-text text-muted">
                    Participez aux événements de plantation et d'entretien des espaces verts.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection