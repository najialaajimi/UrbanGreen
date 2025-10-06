@extends('layouts.app')

@section('title', 'Inscription - UrbanGreen')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">
                    <i class="fas fa-user-plus me-2"></i>Rejoindre UrbanGreen
                </h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Informations de base -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom complet *</label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                       id="nom" name="nom" value="{{ old('nom') }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse email *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telephone" class="form-label">Téléphone *</label>
                                <input type="tel" class="form-control @error('telephone') is-invalid @enderror" 
                                       id="telephone" name="telephone" value="{{ old('telephone') }}" required>
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Type de compte *</label>
                                <select class="form-select @error('type') is-invalid @enderror" 
                                        id="type" name="type" required onchange="toggleFields()">
                                    <option value="">Sélectionnez...</option>
                                    <option value="citoyen" {{ old('type') == 'citoyen' ? 'selected' : '' }}>Citoyen</option>
                                    <option value="association" {{ old('type') == 'association' ? 'selected' : '' }}>Association</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Champs pour citoyen -->
                    <div id="citoyen-fields" style="display: {{ old('type') == 'citoyen' ? 'block' : 'none' }};">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="adresse" class="form-label">Adresse *</label>
                                    <input type="text" class="form-control @error('adresse') is-invalid @enderror" 
                                           id="adresse" name="adresse" value="{{ old('adresse') }}">
                                    @error('adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="quartier" class="form-label">Quartier *</label>
                                    <input type="text" class="form-control @error('quartier') is-invalid @enderror" 
                                           id="quartier" name="quartier" value="{{ old('quartier') }}">
                                    @error('quartier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Champs pour association -->
                    <div id="association-fields" style="display: {{ old('type') == 'association' ? 'block' : 'none' }};">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="numero_siret" class="form-label">Numéro SIRET *</label>
                                    <input type="text" class="form-control @error('numero_siret') is-invalid @enderror" 
                                           id="numero_siret" name="numero_siret" value="{{ old('numero_siret') }}">
                                    @error('numero_siret')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="domaine" class="form-label">Domaine d'activité *</label>
                                    <input type="text" class="form-control @error('domaine') is-invalid @enderror" 
                                           id="domaine" name="domaine" value="{{ old('domaine') }}">
                                    @error('domaine')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="date_creation" class="form-label">Date de création *</label>
                            <input type="date" class="form-control @error('date_creation') is-invalid @enderror" 
                                   id="date_creation" name="date_creation" value="{{ old('date_creation') }}">
                            @error('date_creation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Mot de passe -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe *</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirmer le mot de passe *</label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Créer mon compte
                        </button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <p class="mb-0">Déjà un compte ? 
                        <a href="{{ route('login') }}" class="text-success text-decoration-none">
                            Se connecter
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFields() {
    const type = document.getElementById('type').value;
    document.getElementById('citoyen-fields').style.display = type === 'citoyen' ? 'block' : 'none';
    document.getElementById('association-fields').style.display = type === 'association' ? 'block' : 'none';
    
    // Reset required attributes
    const citoyenFields = document.getElementById('citoyen-fields').querySelectorAll('input');
    const associationFields = document.getElementById('association-fields').querySelectorAll('input');
    
    citoyenFields.forEach(field => field.required = type === 'citoyen');
    associationFields.forEach(field => field.required = type === 'association');
}
</script>
@endsection