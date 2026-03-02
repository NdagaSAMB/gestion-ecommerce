<?php

echo "🔐 Amélioration du design de la page de login\n\n";

// 1. Créer un CSS spécifique pour la page de login
echo "📄 Création du CSS pour la page de login:\n";
$loginCSS = '/* Design moderne pour la page de login */
.login-container {
    min-height: 100vh;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.login-container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    animation: backgroundMove 20s linear infinite;
}

@keyframes backgroundMove {
    0% { transform: translate(0, 0); }
    100% { transform: translate(60px, 60px); }
}

.login-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    padding: 0;
    max-width: 420px;
    width: 100%;
    border: 1px solid rgba(255, 255, 255, 0.2);
    animation: slideUp 0.6s ease-out;
    position: relative;
    z-index: 10;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-header {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 30px;
    text-align: center;
    border-radius: 20px 20px 0 0;
    position: relative;
}

.login-header::after {
    content: "";
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 20px;
    height: 20px;
    background: var(--secondary-color);
    border-radius: 50%;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.login-body {
    padding: 40px 30px 30px;
}

.login-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.login-subtitle {
    color: #6c757d;
    margin-bottom: 30px;
    font-size: 0.95rem;
}

.login-form .form-group {
    margin-bottom: 25px;
    position: relative;
}

.login-form .form-label {
    color: var(--text-dark);
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.login-form .form-label i {
    color: var(--secondary-color);
    font-size: 0.9rem;
}

.login-form .form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 12px 15px 12px 45px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
    width: 100%;
}

.login-form .form-control:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    background: white;
    outline: none;
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 42px;
    color: #6c757d;
    font-size: 1.1rem;
    transition: color 0.3s ease;
}

.login-form .form-control:focus + .input-icon {
    color: var(--secondary-color);
}

.login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    font-size: 0.9rem;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-dark);
}

.remember-me input[type="checkbox"] {
    width: 18px;
    height: 18px;
    border-radius: 4px;
    border: 2px solid #e9ecef;
    cursor: pointer;
}

.forgot-password {
    color: var(--secondary-color);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.forgot-password:hover {
    color: var(--primary-color);
    text-decoration: underline;
}

.login-btn {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
    border-radius: 10px;
    padding: 14px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
    width: 100%;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    position: relative;
    overflow: hidden;
}

.login-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

.login-btn:hover::before {
    left: 100%;
}

.login-btn:active {
    transform: translateY(0);
}

.login-footer {
    text-align: center;
    padding: 20px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
    border-radius: 0 0 20px 20px;
}

.login-footer p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

.login-footer a {
    color: var(--secondary-color);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.login-footer a:hover {
    color: var(--primary-color);
    text-decoration: underline;
}

/* Alertes pour le login */
.login-alert {
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 25px;
    border: none;
    font-weight: 500;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

.login-alert.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border-left: 4px solid #e74c3c;
}

.login-alert.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 4px solid #27ae60;
}

/* Responsive */
@media (max-width: 480px) {
    .login-card {
        margin: 10px;
        max-width: 100%;
    }
    
    .login-header {
        padding: 25px 20px;
    }
    
    .login-body {
        padding: 30px 20px 20px;
    }
    
    .login-title {
        font-size: 1.5rem;
    }
    
    .login-options {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
}

/* Animation de chargement */
.loading-spinner {
    display: none;
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-left: 10px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.login-btn.loading .loading-spinner {
    display: inline-block;
}

.login-btn.loading .btn-text {
    opacity: 0.7;
}

/* Effet de focus amélioré */
.form-group:focus-within .input-icon {
    color: var(--secondary-color);
    transform: scale(1.1);
}

/* Validation des champs */
.form-control.is-invalid {
    border-color: #e74c3c;
    background: #fdf2f2;
}

.form-control.is-valid {
    border-color: #27ae60;
    background: #f2fdf2f;
}

.invalid-feedback {
    color: #e74c3c;
    font-size: 0.875rem;
    margin-top: 5px;
    display: block;
}

.valid-feedback {
    color: #27ae60;
    font-size: 0.875rem;
    margin-top: 5px;
    display: block;
}';

file_put_contents('public/css/login-design.css', $loginCSS);
echo "  ✅ CSS pour la page de login créé: public/css/login-design.css\n";

// 2. Mettre à jour la vue de login
echo "\n📄 Mise à jour de la vue de login:\n";
$loginView = '@extends(\'layouts.app\')

@section(\'title\', \'Connexion\')
@section(\'header\', \'Connexion\')

@section(\'content\')
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-user-circle fa-3x mb-3"></i>
            <h2 class="login-title">Bienvenue</h2>
            <p class="login-subtitle">Connectez-vous pour accéder à votre espace</p>
        </div>
        
        <div class="login-body">
            @if ($errors->any())
                <div class="login-alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif
            
            @if (session(\'error\'))
                <div class="login-alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session(\'error\') }}
                </div>
            @endif
            
            @if (session(\'success\'))
                <div class="login-alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session(\'success\') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route(\'login\') }}" class="login-form">
                @csrf
                
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i>
                        Adresse Email
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control @error(\'email\') ? \'is-invalid\' : \'\' @enderror" 
                           placeholder="exemple@email.com" 
                           value="{{ old(\'email\') }}" 
                           required 
                           autocomplete="email">
                    <i class="fas fa-envelope input-icon"></i>
                    @error(\'email\')
                        <div class="invalid-feedback">
                            <i class="fas fa-times-circle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i>
                        Mot de passe
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control @error(\'password\') ? \'is-invalid\' : \'\' @enderror" 
                           placeholder="•••••••••" 
                           required 
                           autocomplete="current-password">
                    <i class="fas fa-lock input-icon"></i>
                    @error(\'password\')
                        <div class="invalid-feedback">
                            <i class="fas fa-times-circle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <div class="login-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" {{ old(\'remember\') ? \'checked\' : \'\' }}>
                        <span>Se souvenir de moi</span>
                    </label>
                    
                    <a href="#" class="forgot-password">
                        Mot de passe oublié ?
                    </a>
                </div>
                
                <button type="submit" class="login-btn" id="loginBtn">
                    <span class="btn-text">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </span>
                    <div class="loading-spinner"></div>
                </button>
            </form>
        </div>
        
        <div class="login-footer">
            <p>
                Pas encore de compte ? 
                <a href="{{ route(\'register\') }}">Créer un compte</a>
            </p>
        </div>
    </div>
</div>
@endsection

<!-- JavaScript pour la page de login -->
@section(\'scripts\')
<script>
document.addEventListener(\'DOMContentLoaded\', function() {
    const loginForm = document.querySelector(\'.login-form\');
    const loginBtn = document.querySelector(\'#loginBtn\');
    
    // Animation du formulaire
    loginForm.addEventListener(\'submit\', function(e) {
        loginBtn.classList.add(\'loading\');
        loginBtn.disabled = true;
        
        // Simuler un délai pour voir l\'animation
        setTimeout(() => {
            // Le formulaire sera soumis normalement
        }, 100);
    });
    
    // Animation des champs
    const formControls = document.querySelectorAll(\'.form-control\');
    formControls.forEach(control => {
        control.addEventListener(\'focus\', function() {
            this.parentElement.classList.add(\'focus-within\');
        });
        
        control.addEventListener(\'blur\', function() {
            this.parentElement.classList.remove(\'focus-within\');
        });
    });
    
    // Validation en temps réel
    const emailInput = document.querySelector(\'#email\');
    const passwordInput = document.querySelector(\'#password\');
    
    emailInput.addEventListener(\'input\', function() {
        validateEmail(this);
    });
    
    passwordInput.addEventListener(\'input\', function() {
        validatePassword(this);
    });
    
    function validateEmail(input) {
        const emailRegex = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;
        if (emailRegex.test(input.value)) {
            input.classList.remove(\'is-invalid\');
            input.classList.add(\'is-valid\');
        } else if (input.value.length > 0) {
            input.classList.remove(\'is-valid\');
            input.classList.add(\'is-invalid\');
        }
    }
    
    function validatePassword(input) {
        if (input.value.length >= 6) {
            input.classList.remove(\'is-invalid\');
            input.classList.add(\'is-valid\');
        } else if (input.value.length > 0) {
            input.classList.remove(\'is-valid\');
            input.classList.add(\'is-invalid\');
        }
    }
    
    // Effet de particules animées
    createParticles();
});

function createParticles() {
    const container = document.querySelector(\'.login-container\');
    
    for (let i = 0; i < 20; i++) {
        const particle = document.createElement(\'div\');
        particle.style.position = \'absolute\';
        particle.style.width = Math.random() * 4 + \'px\';
        particle.style.height = particle.style.width;
        particle.style.background = \'rgba(255, 255, 255, 0.1)\';
        particle.style.borderRadius = \'50%\';
        particle.style.left = Math.random() * 100 + \'%\';
        particle.style.top = Math.random() * 100 + \'%\';
        particle.style.animation = `float ${Math.random() * 10 + 10}s linear infinite`;
        container.appendChild(particle);
    }
}

// Ajouter l\'animation float
const style = document.createElement(\'style\');
style.textContent = `
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
`;
document.head.appendChild(style);
</script>
@endsection';

file_put_contents('resources/views/auth/login.blade.php', $loginView);
echo "  ✅ Vue de login mise à jour\n";

// 3. Mettre à jour le layout pour inclure le CSS de login
echo "\n📄 Mise à jour du layout pour le CSS de login:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $layoutContent = file_get_contents($layoutPath);
    
    // Ajouter une condition pour inclure le CSS de login uniquement sur la page de login
    $loginCSSLink = '    @if(request()->routeIs(\'login\'))
        <!-- Login Design CSS -->
        <link href="{{ asset(\'css/login-design.css\') }}" rel="stylesheet">
    @endif';
    
    if (strpos($layoutContent, 'login-design.css') === false) {
        $updatedLayout = str_replace('</head>', $loginCSSLink . "\n</head>", $layoutContent);
        file_put_contents($layoutPath, $updatedLayout);
        echo "  ✅ Layout mis à jour avec le CSS de login\n";
    } else {
        echo "  ✅ Layout contient déjà le CSS de login\n";
    }
}

// 4. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🔐 Design de la page de login amélioré!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ CSS moderne: public/css/login-design.css\n";
echo "  ✅ Vue repensée: resources/views/auth/login.blade.php\n";
echo "  ✅ Layout mis à jour: Inclusion conditionnelle du CSS\n";
echo "  ✅ Animations: Effets visuels et interactions\n";
echo "  ✅ Validation: Feedback en temps réel\n";
echo "  ✅ Responsive: Adaptation mobile/desktop\n";

echo "\n🎨 Caractéristiques du design:\n";
echo "  🎨 Deux couleurs: Bleu marine et Bleu clair\n";
echo "  ✨ Animations: Particules flottantes, transitions\n";
echo "  🌟 Effets: Glass morphism, dégradés, ombres\n";
echo "  📱 Responsive: Parfaitement adapté mobile\n";
echo "  🔐 Sécurité: Validation visuelle des champs\n";

echo "\n🌐 Accès à la page de login:\n";
echo "  🔐 Login: http://127.0.0.1:8000/login\n";
echo "  📧 Email: nsamb2275@gmail.com\n";
echo "  🔑 Mot de passe: Mbaye2009\n";
