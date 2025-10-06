@extends('layouts.app')

@section('title', $projet->nom . ' - UrbanGreen')

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- En-tête du projet -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h1 class="h3 mb-2">{{ $projet->nom }}</h1>
                        <div class="d-flex gap-3 mb-3">
                            <span class="badge bg-{{ $projet->statut == 'actif' ? 'success' : ($projet->statut == 'termine' ? 'secondary' : 'warning') }} fs-6">
                                {{ ucfirst($projet->statut) }}
                            </span>
                            <span class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>{{ $projet->localisation }}
                            </span>
                        </div>
                    </div>
                    @can('update', $projet)
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('projets.edit', $projet->id) }}">
                                        <i class="fas fa-edit me-2"></i>Modifier
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('projets.participations', $projet->id) }}">
                                        <i class="fas fa-users me-2"></i>Gérer les participations
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('projets.destroy', $projet->id) }}" 
                                          id="delete-form" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="dropdown-item text-danger" 
                                                onclick="confirmDelete()">
                                            <i class="fas fa-trash me-2"></i>Supprimer
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endcan
                </div>

                <p class="card-text">{{ $projet->description }}</p>

                <!-- Progression -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Progression du projet</h6>
                        <span class="text-muted">{{ round($projet->pourcentage_completion) }}%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" 
                             style="width: {{ $projet->pourcentage_completion }}%">
                        </div>
                    </div>
                    <div class="text-center mt-1">
                        <small class="text-muted">
                            {{ $projet->plantes_actuelles }} / {{ $projet->objectif_plantes }} plantes plantées
                        </small>
                    </div>
                </div>

                <!-- Informations -->
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <i class="fas fa-users fa-2x text-success mb-2"></i>
                            <h5>{{ $projet->participations->where('statut', 'confirme')->count() }}</h5>
                            <small class="text-muted">Participants</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <i class="fas fa-seedling fa-2x text-success mb-2"></i>
                            <h5>{{ $projet->espacesVerts->count() }}</h5>
                            <small class="text-muted">Espaces verts</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <i class="fas fa-calendar fa-2x text-success mb-2"></i>
                            <h5>{{ $projet->evenements->count() }}</h5>
                            <small class="text-muted">Événements</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Espaces verts -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-tree me-2 text-success"></i>Espaces verts
                </h5>
            </div>
            <div class="card-body">
                @if($projet->espacesVerts->count() > 0)
                    <div class="row">
                        @foreach($projet->espacesVerts as $espace)
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $espace->nom }}</h6>
                                        <p class="card-text small text-muted mb-2">
                                            <i class="fas fa-tag me-1"></i>{{ ucfirst($espace->type) }}
                                        </p>
                                        <p class="card-text small text-muted mb-2">
                                            <i class="fas fa-ruler-combined me-1"></i>{{ $espace->superficie }} m²
                                        </p>
                                        <p class="card-text small text-muted">
                                            <i class="fas fa-seedling me-1"></i>{{ $espace->nombre_plantes }} plantes
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Aucun espace vert créé pour ce projet</p>
                @endif
            </div>
        </div>

        <!-- Événements associés -->
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-alt me-2 text-info"></i>Événements à venir
                </h5>
                @can('create', [App\Models\Evenement::class, $projet])
                    <a href="{{ route('evenements.create') }}?projet_id={{ $projet->id }}" 
                       class="btn btn-sm btn-success">
                        <i class="fas fa-plus me-1"></i>Nouvel événement
                    </a>
                @endcan
            </div>
            <div class="card-body">
                @if($projet->evenements->where('date_debut', '>=', now())->count() > 0)
                    @foreach($projet->evenements->where('date_debut', '>=', now())->take(3) as $evenement)
                        <div class="card mb-3 border-info">
                            <div class="card-body py-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-title mb-1">
                                            <a href="{{ route('evenements.show', $evenement->id) }}" 
                                               class="text-decoration-none">
                                                {{ $evenement->nom }}
                                            </a>
                                        </h6>
                                        <p class="card-text small text-muted mb-1">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $evenement->date_debut->format('d/m/Y H:i') }}
                                        </p>
                                        <p class="card-text small text-muted mb-1">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $evenement->lieu }}
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-info">{{ ucfirst($evenement->type) }}</span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $evenement->nombre_participants }}/{{ $evenement->participants_max }}
                                        </small>
                                    </div>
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

    <div class="col-md-4">
        <!-- Participation -->
        @if(Auth::user()->estCitoyen && !$userParticipation)
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-handshake me-2"></i>Participer au projet
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('projets.participer', $projet->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle souhaité</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Choisir un rôle</option>
                                <option value="benevole">Bénévole</option>
                                <option value="coordinateur">Coordinateur</option>
                                <option value="expert">Expert</option>
                                <option value="participant">Participant</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="commentaires" class="form-label">Commentaires (optionnel)</label>
                            <textarea class="form-control" id="commentaires" name="commentaires" 
                                      rows="3" placeholder="Présentez-vous et vos motivations..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-paper-plane me-2"></i>Postuler
                        </button>
                    </form>
                </div>
            </div>
        @elseif($userParticipation)
            <div class="card mb-4">
                <div class="card-header bg-{{ $userParticipation->statut == 'confirme' ? 'success' : 'warning' }} text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-check me-2"></i>Votre participation
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Rôle :</strong> {{ ucfirst($userParticipation->role) }}
                    </p>
                    <p class="mb-2">
                        <strong>Statut :</strong> 
                        <span class="badge bg-{{ $userParticipation->statut == 'confirme' ? 'success' : 'warning' }}">
                            {{ ucfirst($userParticipation->statut) }}
                        </span>
                    </p>
                    <p class="mb-0">
                        <strong>Date :</strong> 
                        {{ $userParticipation->date_participation->format('d/m/Y') }}
                    </p>
                    @if($userParticipation->commentaires)
                        <hr>
                        <p class="mb-0">
                            <strong>Vos commentaires :</strong><br>
                            {{ $userParticipation->commentaires }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        <!-- Informations organisateur -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2 text-primary"></i>Informations
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Organisateur :</strong><br>
                    {{ $projet->association->utilisateur->nom }}
                </div>
                <div class="mb-3">
                    <strong>Date de création :</strong><br>
                    {{ $projet->date_creation->format('d/m/Y') }}
                </div>
                @if($projet->citoyenProposant)
                    <div class="mb-3">
                        <strong>Proposé par :</strong><br>
                        {{ $projet->citoyenProposant->utilisateur->nom }}
                    </div>
                @endif
                @if($projet->date_debut)
                    <div class="mb-3">
                        <strong>Date de début :</strong><br>
                        {{ $projet->date_debut->format('d/m/Y') }}
                    </div>
                @endif
                @if($projet->date_fin)
                    <div>
                        <strong>Date de fin :</strong><br>
                        {{ $projet->date_fin->format('d/m/Y') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Participants -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2 text-success"></i>Participants
                </h5>
            </div>
            <div class="card-body">
                @if($projet->participations->where('statut', 'confirme')->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($projet->participations->where('statut', 'confirme')->take(5) as $participation)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">{{ $participation->citoyen->utilisateur->nom }}</h6>
                                        <small class="text-muted">{{ ucfirst($participation->role) }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($projet->participations->where('statut', 'confirme')->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('projets.participations', $projet->id) }}" 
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

<script>
function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce projet ? Cette action est irréversible.')) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endsection