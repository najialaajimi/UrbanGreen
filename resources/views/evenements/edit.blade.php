@extends('layouts.app')

@section('title', 'Modifier l\'événement - ' . $evenement->nom)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Modifier l'événement
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('evenements.update', $evenement->id) }}" id="event-form">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom de l'événement *</label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                       id="nom" name="nom" value="{{ old('nom', $evenement->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Type d'événement *</label>
                                <select class="form-select @error('type') is-invalid @enderror" 
                                        id="type" name="type" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="plantation" {{ old('type', $evenement->type) == 'plantation' ? 'selected' : '' }}>🌱 Plantation</option>
                                    <option value="entretien" {{ old('type', $evenement->type) == 'entretien' ? 'selected' : '' }}>✂️ Entretien</option>
                                    <option value="formation" {{ old('type', $evenement->type) == 'formation' ? 'selected' : '' }}>🎓 Formation</option>
                                    <option value="reunion" {{ old('type', $evenement->type) == 'reunion' ? 'selected' : '' }}>🤝 Réunion</option>
                                    <option value="festival" {{ old('type', $evenement->type) == 'festival' ? 'selected' : '' }}>🎉 Festival</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" required>{{ old('description', $evenement->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_debut" class="form-label">Date et heure de début *</label>
                                <input type="datetime-local" class="form-control @error('date_debut') is-invalid @enderror" 
                                       id="date_debut" name="date_debut" 
                                       value="{{ old('date_debut', $evenement->date_debut->format('Y-m-d\TH:i')) }}" required>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_fin" class="form-label">Date et heure de fin *</label>
                                <input type="datetime-local" class="form-control @error('date_fin') is-invalid @enderror" 
                                       id="date_fin" name="date_fin" 
                                       value="{{ old('date_fin', $evenement->date_fin->format('Y-m-d\TH:i')) }}" required>
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="participants_max" class="form-label">Nombre maximum de participants *</label>
                                <input type="number" class="form-control @error('participants_max') is-invalid @enderror" 
                                       id="participants_max" name="participants_max" 
                                       value="{{ old('participants_max', $evenement->participants_max) }}" min="1" max="1000" required>
                                <div class="form-text">
                                    Actuellement {{ $evenement->participants()->wherePivot('statut', 'confirme')->count() }} participants confirmés
                                </div>
                                @error('participants_max')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="projet_id" class="form-label">Projet associé</label>
                                <select class="form-select @error('projet_id') is-invalid @enderror" 
                                        id="projet_id" name="projet_id">
                                    <option value="">Aucun projet associé</option>
                                    @foreach($projets as $projet)
                                        <option value="{{ $projet->id }}" {{ old('projet_id', $evenement->projet_id) == $projet->id ? 'selected' : '' }}>
                                            {{ $projet->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('projet_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="lieu" class="form-label">Lieu *</label>
                        <input type="text" class="form-control @error('lieu') is-invalid @enderror" 
                               id="lieu" name="lieu" value="{{ old('lieu', $evenement->lieu) }}" required>
                        @error('lieu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('evenements.show', $evenement->id) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Annuler
                        </a>
                        <div>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Section suppression -->
        @can('delete', $evenement)
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Zone dangereuse
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    La suppression de cet événement est irréversible. Tous les participants seront désinscrits.
                </p>
                <form method="POST" action="{{ route('evenements.destroy', $evenement->id) }}" 
                      id="delete-form" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i>Supprimer l'événement
                    </button>
                </form>
            </div>
        </div>
        @endcan
    </div>
</div>

@push('scripts')
<script>
function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet événement ? Tous les participants seront désinscrits. Cette action est irréversible.')) {
        document.getElementById('delete-form').submit();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const dateDebut = document.getElementById('date_debut');
    const dateFin = document.getElementById('date_fin');

    dateDebut.addEventListener('change', function() {
        dateFin.min = this.value;
    });
});
</script>
@endpush
@endsection