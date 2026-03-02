<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SHEIN Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SHEIN Design CSS -->
    <link href="{{ asset('css/shein-design.css') }}" rel="stylesheet">
    
    <style>
        .shein-login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--shein-primary) 0%, #333 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .shein-login-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: backgroundMove 30s linear infinite;
        }
        
        @keyframes backgroundMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }
        
        .shein-login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 420px;
            width: 100%;
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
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
        
        .shein-login-header {
            background: linear-gradient(135deg, var(--shein-accent), #ff5252);
            padding: 3rem 2rem;
            text-align: center;
            color: white;
        }
        
        .shein-login-logo {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }
        
        .shein-login-body {
            padding: 3rem 2rem;
        }
        
        .shein-login-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--shein-primary);
            margin-bottom: 0.5rem;
        }
        
        .shein-login-subtitle {
            color: var(--shein-gray);
            margin-bottom: 2rem;
        }
        
        .shein-login-form .shein-form-group {
            margin-bottom: 1.5rem;
        }
        
        .shein-login-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--shein-accent), #ff5252);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .shein-login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,107,0.3);
        }
        
        .shein-login-footer {
            padding: 2rem;
            text-align: center;
            background: var(--shein-light);
            border-top: 1px solid var(--shein-light);
        }
        
        .shein-alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: none;
            font-weight: 500;
        }
        
        .shein-alert-danger {
            background: rgba(220,53,69,0.1);
            color: #dc3545;
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body>
    <div class="shein-login-container">
        <div class="shein-login-card">
            <div class="shein-login-header">
                <div class="shein-login-logo">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h1>SHEIN Commerce</h1>
                <p class="mb-0">Plateforme E-Commerce Moderne</p>
            </div>
            
            <div class="shein-login-body">
                @if ($errors->any())
                    <div class="shein-alert shein-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="shein-alert shein-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                    </div>
                @endif
                
                <h2 class="shein-login-title">Connexion</h2>
                <p class="shein-login-subtitle">Accédez à votre espace de gestion</p>
                
                <form method="POST" action="{{ route('login') }}" class="shein-login-form">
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
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label class="d-flex align-items-center">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="me-2">
                            <span class="small">Se souvenir de moi</span>
                        </label>
                        
                        <a href="#" class="small text-decoration-none" style="color: var(--shein-accent);">
                            Mot de passe oublié ?
                        </a>
                    </div>
                    
                    <button type="submit" class="shein-login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </button>
                </form>
            </div>
            
            <div class="shein-login-footer">
                <p class="mb-0 small text-muted">
                    Pas encore de compte ? 
                    <a href="#" style="color: var(--shein-accent);">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>