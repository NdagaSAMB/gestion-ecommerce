<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Simplifié -->
    <link href="{{ asset('css/shein-simple.css') }}" rel="stylesheet">
    
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color) 0%, #000000 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .login-card {
            background: var(--bg-white);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }
        
        .login-header {
            background: var(--primary-color);
            padding: 2rem;
            text-align: center;
            color: var(--text-light);
        }
        
        .login-logo {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .login-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .login-subtitle {
            color: #6c757d;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
        }
        
        .login-btn {
            width: 100%;
            background: var(--secondary-color);
            color: var(--text-light);
            padding: 0.8rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        
        .login-btn:hover {
            background: #ff5252;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255,107,107,0.3);
        }
        
        .login-footer {
            padding: 1.5rem;
            text-align: center;
            background: var(--bg-light);
            border-top: 1px solid var(--border-light);
        }
        
        .login-alert {
            border-radius: 6px;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: none;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .login-alert-danger {
            background: rgba(220,53,69,0.1);
            color: #dc3545;
            border-left: 3px solid #dc3545;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .forgot-password {
            display: block;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--secondary-color);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #ff5252;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h1>Gestion Commerce</h1>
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
                
                <h2 class="login-title">Connexion</h2>
                <p class="login-subtitle">Accédez à votre espace de gestion</p>
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="shein-form-group">
                        <label class="shein-form-label">
                            <i class="fas fa-envelope me-2"></i>
                            Adresse Email
                        </label>
                        <input type="email" 
                               name="email" 
                               class="shein-form-control @error('email') ? 'is-invalid' : '' @enderror" 
                               placeholder="exemple@email.com" 
                               value="{{ old('email') }}" 
                               required 
                               autocomplete="email">
                        @error('email')
                            <div class="text-danger small mt-1">
                                <i class="fas fa-times-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="shein-form-group">
                        <label class="shein-form-label">
                            <i class="fas fa-lock me-2"></i>
                            Mot de passe
                        </label>
                        <input type="password" 
                               name="password" 
                               class="shein-form-control @error('password') ? 'is-invalid' : '' @enderror" 
                               placeholder="•••••••••" 
                               required 
                               autocomplete="current-password">
                        @error('password')
                            <div class="text-danger small mt-1">
                                <i class="fas fa-times-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <label class="remember-me">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Se souvenir de moi</span>
                    </label>
                    
                    <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                    
                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </button>
                </form>
            </div>
            
            <div class="login-footer">
                <p class="mb-0 small text-muted">
                    Pas encore de compte ? 
                    <a href="#" style="color: var(--secondary-color);">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>