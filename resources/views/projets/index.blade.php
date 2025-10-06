@extends('layouts.app')

@section('title', 'Projets - UrbanGreen')

@section('content')
<div class="row mb-4">
    <div class="col-8">
        <h1 class="h3 mb-0">
            <i class="fas fa-project-diagram me-2 text-success"></i>Projets
        </h1>
        <p class="text-muted">Découvrez et rejoignez les projets de végétalisation urbaine</p>
    </div>
    <div class="col-4 text-end">
        @if(Auth::user()->estCitoyen || Auth::user()->estAssociation)
            <a href="{{ route('projets.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Nouveau projet
            </a>
        @endif
    </div>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('projets.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="termine" {{ request('statut') == 'termine' ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="localisation" class="form-label">Localisation</label>
                    <input type="text" class="form-control" id="localisation" name="localisation" 
                           value="{{ request('localisation') }}" placeholder="Quartier, ville...">
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Recherche</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nom du projet...">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-filter me-2"></i>Filtrer
                    </button>
                    <a href="{{ route('projets.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Réinitialiser
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des projets -->
<div class="row">
    @forelse($projets as $projet)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 project-card">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title mb-0">
                            <a href="{{ route('projets.show', $projet->id) }}" class="text-decoration-none text-dark">
                                {{ $projet->nom }}
                            </a>
                        </h5>
                        <span class="badge bg-{{ $projet->statut == 'actif' ? 'success' : ($projet->statut == 'termine' ? 'secondary' : 'warning') }}">
                            {{ ucfirst($projet->statut) }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <p class="card-text text-muted">
                        {{ Str::limit($projet->description, 120) }}
                    </p>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">Progression</small>
                            <small class="text-muted">{{ round($projet->pourcentage_completion) }}%</small>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" 
                                 style="width: {{ $projet->pourcentage_completion }}%">
                            </div>
                        </div>
                    </div>
                    
                    <div class="project-info">
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $projet->localisation }}
                            </span>
                            <span>
                                <i class="fas fa-seedling me-1"></i>
                                {{ $projet->plantes_actuelles }}/{{ $projet->objectif_plantes }}
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between text-muted small">
                            <span>
                                <i class="fas fa-users me-1"></i>
                                {{ $projet->participations->where('statut', 'confirme')->count() }} participants
                            </span>
                            <span>
                                <i class="fas fa-calendar me-1"></i>
                                {{ $projet->date_creation->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Par {{ $projet->association->utilisateur->nom }}
                        </small>
                        <a href="{{ route('projets.show', $projet->id) }}" class="btn btn-sm btn-outline-success">
                            Voir détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="fas fa-project-diagram fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun projet trouvé</h5>
                    <p class="text-muted">Aucun projet ne correspond à vos critères de recherche.</p>
                    @if(Auth::user()->estCitoyen || Auth::user()->estAssociation)
                        <a href="{{ route('projets.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Créer le premier projet
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($projets->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            {{ $projets->links() }}
        </div>
    </div>
@endif
@endsection

@push('styles')
<style>
.project-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.project-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>
@endpush