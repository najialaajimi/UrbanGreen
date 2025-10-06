@extends('layouts.app')

@section('title', 'Tableau de bord - UrbanGreen')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">
            <i class="fas fa-tachometer-alt me-2 text-success"></i>Tableau de bord
        </h1>
        <p class="text-muted">Bienvenue, {{ Auth::user()->nom }} !</p>
    </div>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    @if(Auth::user()->estCitoyen)
        <div class="col-md-3 mb-3">
            <div class="card stat-card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $projetsParticipes ?? 0 }}</h4>
                            <p class="mb-0">Projets participés</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-project-diagram fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card stat-card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $heuresContribuees ?? 0 }}</h4>
                            <p class="mb-0">Heures contribuées</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(Auth::user()->estAssociation)
        <div class="col-md-3 mb-3">
            <div class="card stat-card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $projetsCrees ?? 0 }}</h4>
                            <p class="mb-0">Projets créés</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-project-diagram fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card stat-card text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $benevolesTotal ?? 0 }}</h4>
                            <p class="mb-0">Bénévoles</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="col-md-3 mb-3">
        <div class="card stat-card text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $evenementsInscrits ?? 0 }}</h4>
                        <p class="mb-0">Événements</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2 text-warning"></i>Actions rapides
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @if(Auth::user()->estCitoyen)
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('projets.create') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-plus me-2"></i>Proposer un projet
                            </a>
                        </div>
                    @endif
                    
                    @if(Auth::user()->estAssociation)
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('projets.create') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-plus me-2"></i>Créer un projet
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('evenements.create') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-calendar-plus me-2"></i>Organiser un événement
                            </a>
                        </div>
                    @endif
                    
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('projets.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-search me-2"></i>Explorer les projets
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('evenements.index') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-calendar me-2"></i>Voir les événements
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Projets récents -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-project-diagram me-2 text-success"></i>Projets récents
                </h5>
                <a href="{{ route('projets.index') }}" class="btn btn-sm btn-outline-success">
                    Voir tout
                </a>
            </div>
            <div class="card-body">
                @if(isset($projetsRecents) && $projetsRecents->count() > 0)
                    @foreach($projetsRecents as $projet)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-title mb-1">
                                            <a href="{{ route('projets.show', $projet->id) }}" class="text-decoration-none">
                                                {{ $projet->nom }}
                                            </a>
                                        </h6>
                                        <p class="card-text text-muted small mb-2">
                                            {{ Str::limit($projet->description, 100) }}
                                        </p>
                                        <div class="d-flex gap-3">
                                            <span class="badge bg-{{ $projet->statut == 'actif' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($projet->statut) }}
                                            </span>
                                            <span class="text-muted">
                                                <i class="fas fa-map-marker-alt me-1"></i>{{ $projet->localisation }}
                                            </span>
                                            <span class="text-muted">
                                                <i class="fas fa-seedling me-1"></i>
                                                {{ $projet->plantes_actuelles }}/{{ $projet->objectif_plantes }} plantes
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="progress mb-2" style="width: 100px; height: 8px;">
                                            <div class="progress-bar bg-success" 
                                                 style="width: {{ $projet->pourcentage_completion }}%">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ round($projet->pourcentage_completion) }}% complet</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center mb-0">Aucun projet récent</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Événements à venir -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-alt me-2 text-info"></i>Événements à venir
                </h5>
                <a href="{{ route('evenements.index') }}" class="btn btn-sm btn-outline-info">
                    Voir tout
                </a>
            </div>
            <div class="card-body">
                @if(isset($evenementsRecents) && $evenementsRecents->count() > 0)
                    @foreach($evenementsRecents as $evenement)
                        <div class="card mb-3 border-info">
                            <div class="card-body py-2">
                                <h6 class="card-title mb-1">{{ $evenement->nom }}</h6>
                                <p class="card-text text-muted small mb-1">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $evenement->date_debut->format('d/m/Y H:i') }}
                                </p>
                                <p class="card-text text-muted small mb-1">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ Str::limit($evenement->lieu, 30) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-info">{{ ucfirst($evenement->type) }}</span>
                                    <small class="text-muted">
                                        {{ $evenement->nombre_participants }}/{{ $evenement->participants_max }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center mb-0">Aucun événement à venir</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection