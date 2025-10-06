@extends('layouts.app')

@section('title', 'Événements - UrbanGreen')

@section('content')
<div class="row mb-4">
    <div class="col-8">
        <h1 class="h3 mb-0">
            <i class="fas fa-calendar-alt me-2 text-info"></i>Événements
        </h1>
        <p class="text-muted">Participez aux événements de végétalisation près de chez vous</p>
    </div>
    <div class="col-4 text-end">
        @if(Auth::user()->estAssociation)
            <a href="{{ route('evenements.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Nouvel événement
            </a>
        @endif
    </div>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('evenements.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="type" class="form-label">Type d'événement</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">Tous les types</option>
                        <option value="plantation" {{ request('type') == 'plantation' ? 'selected' : '' }}>Plantation</option>
                        <option value="entretien" {{ request('type') == 'entretien' ? 'selected' : '' }}>Entretien</option>
                        <option value="formation" {{ request('type') == 'formation' ? 'selected' : '' }}>Formation</option>
                        <option value="reunion" {{ request('type') == 'reunion' ? 'selected' : '' }}>Réunion</option>
                        <option value="festival" {{ request('type') == 'festival' ? 'selected' : '' }}>Festival</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="search" class="form-label">Recherche</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nom de l'événement...">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-filter me-2"></i>Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des événements -->
<div class="row">
    @forelse($evenements as $evenement)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 event-card">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title mb-0">
                            <a href="{{ route('evenements.show', $evenement->id) }}" class="text-decoration-none text-dark">
                                {{ $evenement->nom }}
                            </a>
                        </h5>
                        <span class="badge bg-{{ $evenement->type == 'plantation' ? 'success' : ($evenement->type == 'formation' ? 'warning' : 'info') }}">
                            {{ ucfirst($evenement->type) }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <p class="card-text text-muted small">
                        {{ Str::limit($evenement->description, 100) }}
                    </p>
                    
                    <div class="event-info">
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>
                                <i class="fas fa-clock me-1"></i>
                                {{ $evenement->date_debut->format('d/m/Y H:i') }}
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between text-muted small mb-3">
                            <span>
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ Str::limit($evenement->lieu, 25) }}
                            </span>
                            <span>
                                <i class="fas fa-users me-1"></i>
                                {{ $evenement->nombre_participants }}/{{ $evenement->participants_max }}
                            </span>
                        </div>

                        <!-- Barre de progression des inscriptions -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">Inscriptions</small>
                                <small class="text-muted">
                                    {{ round(($evenement->nombre_participants / $evenement->participants_max) * 100) }}%
                                </small>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-{{ $evenement->places_restantes > 0 ? 'info' : 'danger' }}" 
                                     style="width: {{ ($evenement->nombre_participants / $evenement->participants_max) * 100 }}%">
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($evenement->projet)
                        <div class="border-top pt-2">
                            <small class="text-muted">
                                <i class="fas fa-project-diagram me-1"></i>
                                Projet : {{ $evenement->projet->nom }}
                            </small>
                        </div>
                    @endif
                </div>
                
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Par {{ $evenement->association->utilisateur->nom }}
                        </small>
                        <a href="{{ route('evenements.show', $evenement->id) }}" class="btn btn-sm btn-outline-info">
                            Détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun événement trouvé</h5>
                    <p class="text-muted">Aucun événement ne correspond à vos critères de recherche.</p>
                    @if(Auth::user()->estAssociation)
                        <a href="{{ route('evenements.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Créer le premier événement
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($evenements->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            {{ $evenements->links() }}
        </div>
    </div>
@endif
@endsection

@push('styles')
<style>
.event-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.event-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>
@endpush