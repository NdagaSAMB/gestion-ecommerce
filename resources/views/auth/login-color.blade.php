<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Nouvelles couleurs -->
    <link href="{{ asset('css/login-new-colors.css') }}" rel="stylesheet">
    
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
                
                @if (session('error'))
                    <div class="login-alert login-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                    </div>
                @endif
                
                @if (session('success'))
                    <div class="login-alert login-alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif
                
                <h2 class="login-title">Connexion</h2>
                <p class="login-subtitle">Accédez à votre espace de gestion</p>
                
                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Adresse Email
                        </label>
                        <input type="email" 
                               name="email" 
                               class="form-control @error('email') ? 'is-invalid' : '' @enderror" 
                               placeholder="exemple@email.com" 
                               value="{{ old('email') }}" 
                               required 
                               autocomplete="email">
                        <i class="fas fa-envelope input-icon"></i>
                        @error('email')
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
                               class="form-control @error('password') ? 'is-invalid' : '' @enderror" 
                               placeholder="•••••••••" 
                               required 
                               autocomplete="current-password">
                        <i class="fas fa-lock input-icon"></i>
                        @error('password')
                            <div class="invalid-feedback">
                                <i class="fas fa-times-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="login-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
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
        document.addEventListener('DOMContentLoaded', function() {
            // Animation des particules
            const particles = document.querySelectorAll('.particle');
            particles.forEach(particle => {
                // Position aléatoire initiale
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 5 + 's';
            });
            
            // Validation en temps réel
            const emailInput = document.querySelector('input[name="email"]');
            const passwordInput = document.querySelector('input[name="password"]');
            
            emailInput.addEventListener('input', function() {
                validateEmail(this);
            });
            
            passwordInput.addEventListener('input', function() {
                validatePassword(this);
            });
            
            function validateEmail(input) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailRegex.test(input.value)) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else if (input.value.length > 0) {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }
            }
            
            function validatePassword(input) {
                if (input.value.length >= 6) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else if (input.value.length > 0) {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }
            }
            
            // Animation du formulaire
            const loginForm = document.querySelector('.login-form');
            const loginBtn = document.querySelector('.login-btn');
            
            loginForm.addEventListener('submit', function(e) {
                // Animation de soumission
                loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Connexion en cours...';
                loginBtn.disabled = true;
            });
        });
    </script>
</body>
</html>