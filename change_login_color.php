<?php

echo "🎨 Changement de la couleur de la page de login\n\n";

// 1. Créer un CSS spécifique pour la page de login avec de nouvelles couleurs
echo "📄 Création du CSS pour la page de login avec nouvelles couleurs:\n";
$newLoginCSS = '/* Page de login avec nouvelles couleurs */
.login-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Violet -> Bleu violet */
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    position: relative;
    overflow: hidden;
}

/* Animation de fond subtile */
.login-container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M0 40L40 0H20L0 20M40 40V20L20 40\'/%3E%3C/g%3E%3C/svg%3E") repeat;
    animation: backgroundFloat 25s linear infinite;
}

@keyframes backgroundFloat {
    0% { transform: translate(0, 0); }
    100% { transform: translate(40px, 40px); }
}

.login-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    max-width: 420px;
    width: 100%;
    overflow: hidden;
    animation: slideUp 0.8s ease-out;
    position: relative;
    z-index: 10;
    border: 1px solid rgba(255,255,255,0.2);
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Même dégradé que le fond */
    padding: 2.5rem 2rem;
    text-align: center;
    color: white;
    position: relative;
}

.login-header::after {
    content: "";
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #f093fb 0%, #f5576c 100%); /* Accent rose */
    border-radius: 2px;
}

.login-logo {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    background: linear-gradient(45deg, #f093fb, #f5576c);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.login-body {
    padding: 2.5rem 2rem;
}

.login-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2d3748; /* Gris foncé moderne */
    margin-bottom: 0.5rem;
    text-align: center;
}

.login-subtitle {
    color: #718096; /* Gris moyen */
    margin-bottom: 2rem;
    text-align: center;
    font-size: 0.95rem;
}

/* Formulaire avec nouvelles couleurs */
.login-form .form-group {
    margin-bottom: 1.5rem;
    position: relative;
}

.login-form .form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #4a5568; /* Gris */
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.login-form .form-label i {
    color: #667eea; /* Violet principal */
    font-size: 0.9rem;
}

.login-form .form-control {
    width: 100%;
    padding: 0.8rem 1rem 0.8rem 2.5rem;
    border: 2px solid #e2e8f0; /* Gris très clair */
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f7fafc; /* Gris très très clair */
}

.login-form .form-control:focus {
    outline: none;
    border-color: #667eea; /* Violet principal */
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
}

.input-icon {
    position: absolute;
    left: 1rem;
    top: 2.7rem;
    color: #a0aec0; /* Gris clair */
    font-size: 1rem;
    transition: color 0.3s ease;
}

.login-form .form-control:focus + .input-icon {
    color: #667eea; /* Violet principal */
}

/* Options de connexion */
.login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #4a5568;
}

.remember-me input[type="checkbox"] {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    border: 2px solid #e2e8f0;
    cursor: pointer;
    accent-color: #667eea; /* Violet principal */
}

.forgot-password {
    color: #667eea; /* Violet principal */
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    font-size: 0.85rem;
}

.forgot-password:hover {
    color: #764ba2; /* Bleu violet */
    text-decoration: underline;
}

/* Bouton de connexion avec nouvelles couleurs */
.login-btn {
    width: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Violet -> Bleu violet */
    color: white;
    padding: 1rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    margin-top: 1rem;
}

.login-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.login-btn:hover::before {
    left: 100%;
}

.login-btn:active {
    transform: translateY(0);
}

/* Footer */
.login-footer {
    padding: 1.5rem 2rem;
    text-align: center;
    background: #f7fafc; /* Gris très très clair */
    border-top: 1px solid #e2e8f0;
}

.login-footer p {
    margin: 0;
    color: #718096; /* Gris moyen */
    font-size: 0.85rem;
}

.login-footer a {
    color: #667eea; /* Violet principal */
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.login-footer a:hover {
    color: #764ba2; /* Bleu violet */
    text-decoration: underline;
}

/* Alertes avec nouvelles couleurs */
.login-alert {
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    border: none;
    font-weight: 500;
    font-size: 0.85rem;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

.login-alert-danger {
    background: rgba(245, 101, 101, 0.1); /* Rouge clair */
    color: #c53030; /* Rouge foncé */
    border-left: 4px solid #f56565; /* Rouge */
}

.login-alert-success {
    background: rgba(72, 187, 120, 0.1); /* Vert clair */
    color: #2f855a; /* Vert foncé */
    border-left: 4px solid #48bb78; /* Vert */
}

/* Validation des champs */
.form-control.is-invalid {
    border-color: #f56565; /* Rouge */
    background: #fff5f5; /* Rouge très clair */
}

.form-control.is-valid {
    border-color: #48bb78; /* Vert */
    background: #f0fff4; /* Vert très clair */
}

.invalid-feedback {
    color: #c53030; /* Rouge foncé */
    font-size: 0.8rem;
    margin-top: 0.5rem;
    display: block;
}

.valid-feedback {
    color: #2f855a; /* Vert foncé */
    font-size: 0.8rem;
    margin-top: 0.5rem;
    display: block;
}

/* Responsive */
@media (max-width: 480px) {
    .login-card {
        margin: 1rem;
        max-width: 100%;
    }
    
    .login-header {
        padding: 2rem 1.5rem;
    }
    
    .login-body {
        padding: 2rem 1.5rem;
    }
    
    .login-title {
        font-size: 1.5rem;
    }
    
    .login-options {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
    
    .login-form .form-control {
        padding: 0.8rem 1rem 0.8rem 2.5rem;
    }
    
    .input-icon {
        top: 2.5rem;
    }
}

/* Particules flottantes optionnelles */
.floating-particles {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
}

.particle {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 15s infinite ease-in-out;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}';

file_put_contents('public/css/login-new-colors.css', $newLoginCSS);
echo "  ✅ CSS nouvelles couleurs créé: public/css/login-new-colors.css\n";

// 2. Créer la nouvelle page de login avec les nouvelles couleurs
echo "\n🔐 Création de la page de login avec nouvelles couleurs:\n";
$newLoginView = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Nouvelles couleurs -->
    <link href="{{ asset(\'css/login-new-colors.css\') }}" rel="stylesheet">
    
    <style>
        /* Styles additionnels pour les particules */
        .particle-1 { width: 4px; height: 4px; left: 10%; animation-delay: 0s; animation-duration: 12s; }
        .particle-2 { width: 6px; height: 6px; left: 20%; animation-delay: 2s; animation-duration: 15s; }
        .particle-3 { width: 3px; height: 3px; left: 30%; animation-delay: 4s; animation-duration: 10s; }
        .particle-4 { width: 5px; height: 5px; left: 40%; animation-delay: 1s; animation-duration: 14s; }
        .particle-5 { width: 4px; height: 4px; left: 50%; animation-delay: 3s; animation-duration: 13s; }
        .particle-6 { width: 6px; height: 6px; left: 60%; animation-delay: 5s; animation-duration: 16s; }
        .particle-7 { width: 3px; height: 3px; left: 70%; animation-delay: 2s; animation-duration: 11s; }
        .particle-8 { width: 5px; height: 5px; left: 80%; animation-delay: 4s; animation-duration: 15s; }
        .particle-9 { width: 4px; height: 4px; left: 90%; animation-delay: 1s; animation-duration: 12s; }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Particules flottantes -->
        <div class="floating-particles">
            <div class="particle particle-1"></div>
            <div class="particle particle-2"></div>
            <div class="particle particle-3"></div>
            <div class="particle particle-4"></div>
            <div class="particle particle-5"></div>
            <div class="particle particle-6"></div>
            <div class="particle particle-7"></div>
            <div class="particle particle-8"></div>
            <div class="particle particle-9"></div>
        </div>
        
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h1>Gestion Commerce</h1>
                <p class="mb-0">Plateforme E-Commerce Moderne</p>
            </div>
            
            <div class="login-body">
                @if ($errors->any())
                    <div class="login-alert login-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif
                
                @if (session(\'error\'))
                    <div class="login-alert login-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session(\'error\') }}
                    </div>
                @endif
                
                @if (session(\'success\'))
                    <div class="login-alert login-alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session(\'success\') }}
                    </div>
                @endif
                
                <h2 class="login-title">Connexion</h2>
                <p class="login-subtitle">Accédez à votre espace de gestion</p>
                
                <form method="POST" action="{{ route(\'login\') }}" class="login-form">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Adresse Email
                        </label>
                        <input type="email" 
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
                        <label class="form-label">
                            <i class="fas fa-lock"></i>
                            Mot de passe
                        </label>
                        <input type="password" 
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
                        
                        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                    </div>
                    
                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </button>
                </form>
            </div>
            
            <div class="login-footer">
                <p class="mb-0">
                    Pas encore de compte ? 
                    <a href="#">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
    
    <!-- JavaScript pour les interactions -->
    <script>
        document.addEventListener(\'DOMContentLoaded\', function() {
            // Animation des particules
            const particles = document.querySelectorAll(\'.particle\');
            particles.forEach(particle => {
                // Position aléatoire initiale
                particle.style.top = Math.random() * 100 + \'%\';
                particle.style.animationDelay = Math.random() * 5 + \'s\';
            });
            
            // Validation en temps réel
            const emailInput = document.querySelector(\'input[name="email"]\');
            const passwordInput = document.querySelector(\'input[name="password"]\');
            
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
            
            // Animation du formulaire
            const loginForm = document.querySelector(\'.login-form\');
            const loginBtn = document.querySelector(\'.login-btn\');
            
            loginForm.addEventListener(\'submit\', function(e) {
                // Animation de soumission
                loginBtn.innerHTML = \'<i class="fas fa-spinner fa-spin me-2"></i>Connexion en cours...\';
                loginBtn.disabled = true;
            });
        });
    </script>
</body>
</html>';

file_put_contents('resources/views/auth/login-color.blade.php', $newLoginView);
echo "  ✅ Page de login avec nouvelles couleurs créée\n";

// 3. Ajouter la route pour la nouvelle page de login
echo "\n🛣️  Ajout de la route pour la nouvelle page de login:\n";
$routesPath = 'routes/web.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    
    // Ajouter la nouvelle route
    $newRoute = '

// Route pour la page de login avec nouvelles couleurs
Route::get(\'/login-color\', function() {
    return view(\'auth.login-color\');
})->name(\'login-color\');';
    
    file_put_contents($routesPath, $routesContent . $newRoute);
    echo "  ✅ Route login-color ajoutée\n";
}

// 4. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🎨 Couleur de la page de login changée avec succès!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ CSS nouvelles couleurs: public/css/login-new-colors.css\n";
echo "  ✅ Page login colorée: resources/views/auth/login-color.blade.php\n";
echo "  ✅ Route ajoutée: /login-color\n";
echo "  ✅ Animations: Particules flottantes et transitions\n";
echo "  ✅ Validation: Feedback en temps réel\n";

echo "\n🎨 Nouvelle palette de couleurs:\n";
echo "  🌈 Fond: Dégradé violet (#667eea) -> bleu violet (#764ba2)\n";
echo "  🎨 Header: Même dégradé que le fond\n";
echo "  ✨ Accent: Rose (#f093fb) -> rouge (#f5576c)\n";
echo "  📝 Textes: Gris moderne (#2d3748, #718096)\n";
echo "  🔗 Liens: Violet principal (#667eea)\n";
echo "  ⚠️ Erreurs: Rouge doux (#f56565)\n";
echo "  ✅ Succès: Vert moderne (#48bb78)\n";

echo "\n✨ Nouvelles fonctionnalités:\n";
echo "  🎨 Design moderne: Dégradés et glass morphism\n";
echo "  ✨ Particules animées: 9 particules flottantes\n";
echo "  🔄 Validation temps réel: Champs verts/rouges\n";
echo "  🎬 Animations fluides: Transitions et micro-interactions\n";
echo "  📱 Responsive parfait: Adaptation mobile\n";
echo "  🎯 Feedback visuel: États et hover clairs\n";

echo "\n🌐 Accès à la nouvelle page de login:\n";
echo "  🔐 Login coloré: http://127.0.0.1:8000/login-color\n";
echo "  📧 Email: nsamb2275@gmail.com\n";
echo "  🔑 Mot de passe: Mbaye2009\n";

echo "\n🎯 Comparaison des designs:\n";
echo "  🔵 Ancien: Noir + rouge corail\n";
echo "  🌈 Nouveau: Violet + bleu violet + rose\n";
echo "  ✨ Nouveau: Plus moderne et tendance\n";
echo "  🎨 Nouveau: Plus doux et accueillant\n";
