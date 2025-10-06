@extends('layouts.app')

@section('title', 'Gestion des participations - ' . $projet->nom)

@section('content')
<div class="row mb-4">
    <div class="col-8">
        <h1 class="h3 mb-0">
            <i class="fas fa-users me-2 text-success"></i>Gestion des participations
        </h1>
        <p class="text-muted">Projet : {{ $projet->nom }}</p>
    </div>
    <div class="col-4 text-end">
        <a href="{{ route('projets.show', $projet->id) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour au projet
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link active" href="#en-attente" data-bs-toggle="tab">
                    En attente
                    <span class="badge bg-warning ms-1">
                        {{ $participations->where('statut', 'en_attente')->count() }}
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#confirmes" data-bs-toggle="tab">
                    Confirmés
                    <span class="badge bg-success ms-1">
                        {{ $participations->where('statut', 'confirme')->count() }}
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#refuses" data-bs-toggle="tab">
                    Refusés
                    <span class="badge bg-danger ms-1">
                        {{ $participations->where('statut', 'refuse')->count() }}
                    </span>
                </a>
            </li>
        </ul>
    </div>
    
    <div class="card-body">
        <div class="tab-content">
            <!-- En attente -->
            <div class="tab-pane fade show active" id="en-attente">
                @if($participations->where('statut', 'en_attente')->count() > 0)
                    @foreach($participations->where('statut', 'en_attente') as $participation)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="mb-1">{{ $participation->citoyen->utilisateur->nom }}</h6>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-envelope me-1"></i>
                                            {{ $participation->citoyen->utilisateur->email }}
                                        </p>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-briefcase me-1"></i>
                                            Rôle souhaité : <strong>{{ ucfirst($participation->role) }}</strong>
                                        </p>
                                        @if($participation->commentaires)
                                            <p class="mb-0">
                                                <strong>Motivation :</strong> 
                                                {{ $participation->commentaires }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <form method="POST" action="{{ route('participations.update', $participation->id) }}" 
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="statut" value="confirme">
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check me-1"></i>Accepter
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('participations.update', $participation->id) }}" 
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="statut" value="refuse">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-times me-1"></i>Refuser
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">Aucune demande en attente</p>
                @endif
            </div>

            <!-- Confirmés -->
            <div class="tab-pane fade" id="confirmes">
                @if($participations->where('statut', 'confirme')->count() > 0)
                    @foreach($participations->where('statut', 'confirme') as $participation)
                        <div class="card mb-3 border-success">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="mb-1">{{ $participation->citoyen->utilisateur->nom }}</h6>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-briefcase me-1"></i>
                                            Rôle : <strong>{{ ucfirst($participation->role) }}</strong>
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-calendar me-1"></i>
                                            Participation depuis le {{ $participation->date_participation->format('d/m/Y') }}
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge bg-success mb-2">Confirmé</span>
                                        <br>
                                        <form method="POST" action="{{ route('participations.destroy', $participation->id) }}" 
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('Retirer ce participant ?')">
                                                <i class="fas fa-user-times me-1"></i>Retirer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">Aucun participant confirmé</p>
                @endif
            </div>

            <!-- Refusés -->
            <div class="tab-pane fade" id="refuses">
                @if($participations->where('statut', 'refuse')->count() > 0)
                    @foreach($participations->where('statut', 'refuse') as $participation)
                        <div class="card mb-3 border-danger">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="mb-1">{{ $participation->citoyen->utilisateur->nom }}</h6>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-briefcase me-1"></i>
                                            Rôle souhaité : {{ ucfirst($participation->role) }}
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-calendar me-1"></i>
                                            Refusé le {{ $participation->updated_at->format('d/m/Y') }}
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge bg-danger">Refusé</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">Aucune participation refusée</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection