@extends('layouts.app')

@section('title', 'Créer un Client')

@section('content')
<style>
/* Design moderne pour la page de création de client avec thème bleu/violet */
.customer-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

/* Header moderne bleu/violet */
.customer-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.customer-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, 
        transparent, 
        rgba(255,255,255,0.1), 
        transparent
    );
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.customer-header-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.customer-title h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.customer-title p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.2rem;
    font-weight: 300;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    border: 2px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Carte du formulaire */
.customer-form-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    overflow: hidden;
    position: relative;
}

.form-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
    animation: gradient-shift 3s ease-in-out infinite;
}

@keyframes gradient-shift {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(10px); }
}

.form-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 1.5rem;
    border-bottom: 1px solid #dee2e6;
}

.form-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.form-body {
    padding: 2rem;
}

/* Champs du formulaire */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.form-label i {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 6px;
    font-size: 10px;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
    transform: translateY(-1px);
}

.form-control:hover {
    border-color: #764ba2;
    background: white;
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
    font-family: inherit;
}

.form-check {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-top: 1rem;
}

.form-check-input {
    width: 24px;
    height: 24px;
    accent-color: #667eea;
    cursor: pointer;
}

.form-check-label {
    font-weight: 500;
    color: #4a5568;
    cursor: pointer;
    user-select: none;
    transition: color 0.3s ease;
}

.form-check-label:hover {
    color: #667eea;
}

/* Boutons d'action */
.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
    margin-top: 3rem;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

.btn {
    padding: 1rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
}

.btn-cancel {
    background: #f8f9fa;
    color: #6c757d;
    border: 2px solid #6c757d;
}

.btn-cancel:hover {
    background: #e9ecef;
    color: #495057;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
}

.btn-submit {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-submit:hover {
    background: linear-gradient(135deg, #764ba2, #667eea);
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
}

.btn-submit:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Responsive */
@media (max-width: 1024px) {
    .customer-form-container {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .customer-page {
        padding: 1rem 0.5rem;
    }
    
    .customer-header {
        padding: 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .customer-title h1 {
        font-size: 2rem;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="customer-page">
    <!-- Header moderne bleu/violet -->
    <div class="customer-header">
        <div class="customer-header-content">
            <div class="customer-title">
                <h1>Créer un Client</h1>
                <p>Ajoutez un nouveau client à votre base</p>
            </div>
            <a href="{{ route('customers.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Retour</span>
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('customers.store') }}">
        @csrf
        
        <div class="customer-form-container">
            <!-- Informations personnelles -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-title">
                        <i class="fas fa-user"></i>
                        Informations Personnelles
                    </div>
                </div>
                <div class="form-body">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            <span>Nom</span>
                        </label>
                        <input type="text" 
                               name="first_name" 
                               class="form-control" 
                               value="{{ old('first_name') }}" 
                               placeholder="Entrez le nom" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            <span>Prénom</span>
                        </label>
                        <input type="text" 
                               name="last_name" 
                               class="form-control" 
                               value="{{ old('last_name') }}" 
                               placeholder="Entrez le prénom" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            <span>Email</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               value="{{ old('email') }}" 
                               placeholder="Entrez l'email" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone"></i>
                            <span>Téléphone</span>
                        </label>
                        <input type="tel" 
                               name="phone" 
                               class="form-control" 
                               value="{{ old('phone') }}" 
                               placeholder="Entrez le téléphone">
                    </div>
                </div>
            </div>

            <!-- Informations professionnelles -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-title">
                        <i class="fas fa-building"></i>
                        Informations Professionnelles
                    </div>
                </div>
                <div class="form-body">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i>
                            <span>Type de Client</span>
                        </label>
                        <select name="type" class="form-control" required>
                            <option value="">Sélectionnez le type</option>
                            <option value="individual" {{ old('type') == 'individual' ? 'selected' : '' }}>Particulier</option>
                            <option value="company" {{ old('type') == 'company' ? 'selected' : '' }}>Entreprise</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i>
                            <span>Nom de l'Entreprise</span>
                        </label>
                        <input type="text" 
                               name="company_name" 
                               class="form-control" 
                               value="{{ old('company_name') }}" 
                               placeholder="Entrez le nom de l'entreprise">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-id-card"></i>
                            <span>ID Fiscal</span>
                        </label>
                        <input type="text" 
                               name="tax_id" 
                               class="form-control" 
                               value="{{ old('tax_id') }}" 
                               placeholder="Entrez l'ID fiscal">
                    </div>
                </div>
            </div>
        </div>

        <!-- Adresse -->
        <div class="form-card">
            <div class="form-header">
                <div class="form-title">
                    <i class="fas fa-map-marker-alt"></i>
                    Adresse
                </div>
            </div>
            <div class="form-body">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-home"></i>
                        <span>Adresse</span>
                    </label>
                    <textarea name="address" 
                              class="form-control" 
                              rows="3" 
                              placeholder="Entrez l'adresse complète">{{ old('address') }}</textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-city"></i>
                            <span>Ville</span>
                        </label>
                        <input type="text" 
                               name="city" 
                               class="form-control" 
                               value="{{ old('city') }}" 
                               placeholder="Entrez la ville">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-mail-bulk"></i>
                            <span>Code Postal</span>
                        </label>
                        <input type="text" 
                               name="postal_code" 
                               class="form-control" 
                               value="{{ old('postal_code') }}" 
                               placeholder="Entrez le code postal">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-globe"></i>
                            <span>Pays</span>
                        </label>
                        <input type="text" 
                               name="country" 
                               class="form-control" 
                               value="{{ old('country') }}" 
                               placeholder="Entrez le pays">
                    </div>
                </div>
            </div>
        </div>

        <!-- Paramètres -->
        <div class="form-card">
            <div class="form-header">
                <div class="form-title">
                    <i class="fas fa-cog"></i>
                    Paramètres
                </div>
            </div>
            <div class="form-body">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-euro-sign"></i>
                        <span>Limite de Crédit</span>
                    </label>
                    <input type="number" 
                           name="credit_limit" 
                           class="form-control" 
                           value="{{ old('credit_limit') ?? 0 }}" 
                           step="0.01"
                           min="0" 
                           placeholder="0.00" 
                           required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-toggle-on"></i>
                        <span>Statut</span>
                    </label>
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="is_active" 
                               id="is_active" 
                               {{ old('is_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Client actif
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="form-actions">
            <a href="{{ route('customers.index') }}" class="btn btn-cancel">
                <i class="fas fa-times"></i>
                <span>Annuler</span>
            </a>
            
            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save"></i>
                <span>Créer le Client</span>
            </button>
        </div>
    </form>
</div>
@endsection