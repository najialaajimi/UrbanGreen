@extends('layouts.app')

@section('title', 'Créer un événement - UrbanGreen')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white py-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar-plus fa-2x me-3"></i>
                    <div>
                        <h4 class="mb-0">Créer un nouvel événement</h4>
                        <p class="mb-0 opacity-75">Organisez un événement de végétalisation pour votre communauté</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('evenements.store') }}" id="eventForm">
                    @csrf

                    <!-- Informations de base -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-success mb-3">
                                <i class="fas fa-info-circle me-2"></i>Informations de base
                            </h5>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nom" class="form-label fw-semibold">
                                    Nom de l'événement <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                       id="nom" name="nom" value="{{ old('nom') }}" 
                                       placeholder="Ex: Plantation d'arbres fruitiers" required>
                                <div class="form-text">Donnez un nom attractif à votre événement</div>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label fw-semibold">
                                    Type d'événement <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('type') is-invalid @enderror" 
                                        id="type" name="type" required>
                                    <option value="">Choisissez un type...</option>
                                    <option value="plantation" {{ old('type') == 'plantation' ? 'selected' : '' }}>
                                        🌱 Plantation
                                    </option>
                                    <option value="entretien" {{ old('type') == 'entretien' ? 'selected' : '' }}>
                                        ✂️ Entretien
                                    </option>
                                    <option value="formation" {{ old('type') == 'formation' ? 'selected' : '' }}>
                                        🎓 Formation
                                    </option>
                                    <option value="reunion" {{ old('type') == 'reunion' ? 'selected' : '' }}>
                                        🤝 Réunion
                                    </option>
                                    <option value="festival" {{ old('type') == 'festival' ? 'selected' : '' }}>
                                        🎉 Festival
                                    </option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            Description détaillée <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="5" 
                                  placeholder="Décrivez en détail votre événement : objectifs, activités prévues, public cible, etc." 
                                  required>{{ old('description') }}</textarea>
                        <div class="form-text">
                            <span id="charCount">0</span> / 500 caractères minimum
                        </div>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dates et horaires -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-success mb-3">
                                <i class="fas fa-clock me-2"></i>Dates et horaires
                            </h5>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_debut" class="form-label fw-semibold">
                                    Date et heure de début <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" class="form-control @error('date_debut') is-invalid @enderror" 
                                       id="date_debut" name="date_debut" value="{{ old('date_debut') }}" 
                                       min="{{ now()->format('Y-m-d\TH:i') }}" required>
                                <div class="form-text">L'événement doit commencer dans le futur</div>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_fin" class="form-label fw-semibold">
                                    Date et heure de fin <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" class="form-control @error('date_fin') is-invalid @enderror" 
                                       id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                                <div class="form-text">Doit être après la date de début</div>
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Lieu et participants -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-success mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i>Lieu et participants
                            </h5>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lieu" class="form-label fw-semibold">
                                    Lieu <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('lieu') is-invalid @enderror" 
                                       id="lieu" name="lieu" value="{{ old('lieu') }}" 
                                       placeholder="Ex: Jardin Communautaire du Centre-ville" required>
                                <div class="form-text">Adresse précise ou nom du lieu</div>
                                @error('lieu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="participants_max" class="form-label fw-semibold">
                                    Nombre maximum de participants <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control @error('participants_max') is-invalid @enderror" 
                                       id="participants_max" name="participants_max" 
                                       value="{{ old('participants_max', 20) }}" min="1" max="1000" required>
                                <div class="form-text">Entre 1 et 1000 participants</div>
                                @error('participants_max')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Projet associé -->
                    <div class="mb-4">
                        <label for="projet_id" class="form-label fw-semibold">
                            <i class="fas fa-project-diagram me-2"></i>Projet associé (optionnel)
                        </label>
                        <select class="form-select @error('projet_id') is-invalid @enderror" 
                                id="projet_id" name="projet_id">
                            <option value="">Aucun projet associé</option>
                            @foreach($projets as $projet)
                                <option value="{{ $projet->id }}" {{ old('projet_id') == $projet->id ? 'selected' : '' }}>
                                    {{ $projet->nom }} - {{ $projet->localisation }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Liez cet événement à l'un de vos projets actifs</div>
                        @error('projet_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Informations supplémentaires -->
                    <div class="mb-4">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="text-success mb-3">
                                    <i class="fas fa-lightbulb me-2"></i>Conseils pour un bon événement
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        Choisissez un nom clair et attractif
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        Décrivez précisément les activités prévues
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        Prévoyez une durée adaptée à vos activités
                                    </li>
                                    <li class="mb-0">
                                        <i class="fas fa-check text-success me-2"></i>
                                        Indiquez le lieu exact avec des repères
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('evenements.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                        </a>
                        
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-outline-danger">
                                <i class="fas fa-eraser me-2"></i>Effacer
                            </button>
                            <button type="submit" class="btn btn-success px-4" id="submitBtn">
                                <i class="fas fa-calendar-plus me-2"></i>Créer l'événement
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.card {
    border: none;
    border-radius: 15px;
}
.card-header {
    border-radius: 15px 15px 0 0 !important;
}
.form-control:focus, .form-select:focus {
    border-color: #2e8b57;
    box-shadow: 0 0 0 0.2rem rgba(46, 139, 87, 0.25);
}
.btn-success {
    background: linear-gradient(135deg, #2e8b57, #3cb371);
    border: none;
    border-radius: 8px;
    font-weight: 600;
}
.btn-success:hover {
    background: linear-gradient(135deg, #267349, #2e8b57);
    transform: translateY(-1px);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('eventForm');
    const dateDebut = document.getElementById('date_debut');
    const dateFin = document.getElementById('date_fin');
    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');

    // Compteur de caractères pour la description
    description.addEventListener('input', function() {
        const count = this.value.length;
        charCount.textContent = count;
        
        if (count < 10) {
            charCount.className = 'text-danger';
        } else if (count < 100) {
            charCount.className = 'text-warning';
        } else {
            charCount.className = 'text-success';
        }
    });

    // Initialiser le compteur
    charCount.textContent = description.value.length;

    // Configurer les dates
    const now = new Date();
    const timezoneOffset = now.getTimezoneOffset() * 60000;
    const localISOTime = new Date(now - timezoneOffset).toISOString().slice(0, 16);
    
    // Définir la date de début minimum à maintenant
    dateDebut.min = localISOTime;

    // Mettre à jour la date de fin minimum quand la date de début change
    dateDebut.addEventListener('change', function() {
        dateFin.min = this.value;
        
        // Si la date de fin est antérieure à la nouvelle date de début, la réinitialiser
        if (dateFin.value && new Date(dateFin.value) <= new Date(this.value)) {
            dateFin.value = '';
        }
    });

    // Validation avant soumission
    form.addEventListener('submit', function(e) {
        let isValid = true;
        const errors = [];

        // Vérifier la description
        if (description.value.length < 10) {
            errors.push('La description doit contenir au moins 10 caractères');
            isValid = false;
        }

        // Vérifier les dates
        const startDate = new Date(dateDebut.value);
        const endDate = new Date(dateFin.value);
        
        if (endDate <= startDate) {
            errors.push('La date de fin doit être après la date de début');
            isValid = false;
        }

        // Vérifier que la date de début est dans le futur
        if (startDate <= new Date()) {
            errors.push('La date de début doit être dans le futur');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            
            // Afficher les erreurs
            let errorHtml = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><strong>Veuillez corriger les erreurs suivantes :</strong><ul class="mb-0 mt-2">';
            errors.forEach(error => {
                errorHtml += `<li>${error}</li>`;
            });
            errorHtml += '</ul></div>';

            // Supprimer les anciennes alertes
            const existingAlert = document.querySelector('.alert.alert-danger');
            if (existingAlert) {
                existingAlert.remove();
            }

            // Insérer la nouvelle alerte
            form.insertAdjacentHTML('afterbegin', errorHtml);

            // Scroll vers le haut
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            // Désactiver le bouton pendant l'envoi
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Création en cours...';
        }
    });

    // Réinitialiser le compteur au reset du formulaire
    form.addEventListener('reset', function() {
        setTimeout(() => {
            charCount.textContent = description.value.length;
            charCount.className = '';
        }, 0);
    });

    // Aide visuelle pour les champs requis
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (!this.value) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    });
});
</script>
@endpush
@endsection