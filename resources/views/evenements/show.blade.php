@extends('layouts.app')

@section('title', $evenement->nom . ' - UrbanGreen')

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- En-tête de l'événement -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h1 class="h3 mb-2">{{ $evenement->nom }}</h1>
                        <div class="d-flex gap-3 mb-3 flex-wrap">
                            <span class="badge bg-{{ $evenement->type == 'plantation' ? 'success' : ($evenement->type == 'formation' ? 'warning' : 'info') }} fs-6">
                                {{ ucfirst($evenement->type) }}
                            </span>
                            <span class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>{{ $evenement->lieu }}
                            </span>
                            <span class="text-muted">
                                <i class="fas fa-users me-1"></i>
                                {{ $evenement->nombre_participants }}/{{ $evenement->participants_max }} participants
                            </span>
                            @if($evenement->date_debut < now())
                                <span class="badge bg-secondary">Terminé</span>
                            @elseif($evenement->date_debut < now()->addDays(7))
                                <span class="badge bg-warning">Bientôt</span>
                            @else
                                <span class="badge bg-success">À venir</span>
                            @endif
                        </div>
                    </div>
                    @can('update', $evenement)
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('evenements.edit', $evenement->id) }}">
                                        <i class="fas fa-edit me-2"></i>Modifier
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('evenements.participants', $evenement->id) }}">
                                        <i class="fas fa-users me-2"></i>Gérer les participants
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('evenements.export-participants', $evenement->id) }}">
                                        <i class="fas fa-download me-2"></i>Exporter les participants
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endcan
                </div>

                <p class="card-text">{{ $evenement->description }}</p>

                <!-- Informations détaillées -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-clock me-2 text-primary"></i>Dates et horaires
                                </h6>
                                <p class="mb-1">
                                    <strong>Début :</strong> 
                                    {{ $evenement->date_debut->format('d/m/Y à H:i') }}
                                </p>
                                <p class="mb-0">
                                    <strong>Fin :</strong> 
                                    {{ $evenement->date_fin->format('d/m/Y à H:i') }}
                                </p>
                                @if($evenement->date_debut > now())
                                    <p class="mb-0 text-muted small">
                                        Dans {{ $evenement->date_debut->diffForHumans() }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2 text-primary"></i>Informations
                                </h6>
                                <p class="mb-1">
                                    <strong>Lieu :</strong> {{ $evenement->lieu }}
                                </p>
                                <p class="mb-1">
                                    <strong>Type :</strong> {{ ucfirst($evenement->type) }}
                                </p>
                                @if($evenement->projet)
                                    <p class="mb-0">
                                        <strong>Projet :</strong> 
                                        <a href="{{ route('projets.show', $evenement->projet->id) }}" class="text-decoration-none">
                                            {{ $evenement->projet->nom }}
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progression des inscriptions -->
                @if($evenement->date_debut > now())
                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Inscriptions</h6>
                        <span class="text-muted">
                            {{ $evenement->nombre_participants }}/{{ $evenement->participants_max }} 
                            ({{ round(($evenement->nombre_participants / $evenement->participants_max) * 100) }}%)
                        </span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-{{ $evenement->places_restantes > 0 ? 'success' : 'danger' }}" 
                             style="width: {{ ($evenement->nombre_participants / $evenement->participants_max) * 100 }}%">
                        </div>
                    </div>
                    <div class="text-center mt-1">
                        <small class="text-muted">
                            @if($evenement->places_restantes > 0)
                                {{ $evenement->places_restantes }} places restantes
                            @else
                                Complet !
                            @endif
                        </small>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Statistiques pour l'organisateur -->
        @if($statistiques)
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Statistiques
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-users fa-2x text-info mb-2"></i>
                            <h5>{{ $statistiques['total_inscrits'] }}</h5>
                            <small class="text-muted">Total inscrits</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                            <h5>{{ $statistiques['inscrits_confirmes'] }}</h5>
                            <small class="text-muted">Confirmés</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-user-plus fa-2x text-warning mb-2"></i>
                            <h5>{{ $statistiques['places_restantes'] }}</h5>
                            <small class="text-muted">Places restantes</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
                            <h5>{{ $statistiques['taux_remplissage'] }}%</h5>
                            <small class="text-muted">Taux de remplissage</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <!-- Actions de participation -->
        @if(Auth::user()->estCitoyen && $evenement->date_debut > now())
            @if(!$userInscrit)
                @if($evenement->places_restantes > 0)
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-check me-2"></i>Participer
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Rejoignez cet événement et contribuez à la végétalisation de votre ville !</p>
                            <form method="POST" action="{{ route('evenements.inscrire', $evenement->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-user-plus me-2"></i>S'inscrire à l'événement
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-times me-2"></i>Complet
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text text-center mb-0">
                                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i><br>
                                Désolé, cet événement est complet.
                            </p>
                        </div>
                    </div>
                @endif
            @else
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-check-circle me-2"></i>Inscrit
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Vous êtes inscrit à cet événement.</p>
                        <form method="POST" action="{{ route('evenements.desinscrire', $evenement->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir vous désinscrire ?')">
                                <i class="fas fa-user-minus me-2"></i>Se désinscrire
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        @endif

        <!-- Informations organisateur -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-user-tie me-2 text-primary"></i>Organisateur
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0">{{ $evenement->association->utilisateur->nom }}</h6>
                        <small class="text-muted">Association</small>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="mb-1">
                        <i class="fas fa-envelope me-2 text-muted"></i>
                        {{ $evenement->association->utilisateur->email }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-phone me-2 text-muted"></i>
                        {{ $evenement->association->utilisateur->telephone }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Participants récents -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2 text-success"></i>Participants
                    <span class="badge bg-success ms-1">{{ $evenement->nombre_participants }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($evenement->participants->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($evenement->participants->take(5) as $participant)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">{{ $participant->utilisateur->nom }}</h6>
                                        <small class="text-muted">
                                            <span class="badge bg-{{ $participant->pivot->statut == 'confirme' ? 'success' : 'warning' }}">
                                                {{ ucfirst($participant->pivot->statut) }}
                                            </span>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($evenement->participants->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('evenements.participants', $evenement->id) }}" 
                               class="btn btn-sm btn-outline-success">
                                Voir tous les participants
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-muted text-center mb-0">Aucun participant pour le moment</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection