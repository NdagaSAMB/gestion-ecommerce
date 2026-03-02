<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS avec bleu foncé -->
    <link href="{{ asset('css/login-blue-colors.css') }}" rel="stylesheet">
    
    <style>
        /* Page de login avec bleu foncé */
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); /* Bleu foncé -> Bleu moyen */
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
            background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M0 40L40 0H20L0 20M40 40V20L20 40'/%3E%3C/g%3E%3C/svg%3E") repeat;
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
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); /* Même dégradé que le fond */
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
            background: linear-gradient(90deg, #3b82f6 0%, #06b6d4 100%); /* Bleu clair -> Cyan */
            border-radius: 2px;
        }

        .login-logo {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #3b82f6, #06b6d4);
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
            color: #1f2937; /* Gris foncé moderne */
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .login-subtitle {
            color: #6b7280; /* Gris moyen */
            margin-bottom: 2rem;
            text-align: center;
            font-size: 0.95rem;
        }

        /* Formulaire avec couleurs bleues */
        .login-form .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .login-form .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #4b5563; /* Gris */
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .login-form .form-label i {
            color: #1e3a8a; /* Bleu foncé principal */
            font-size: 0.9rem;
        }

        .login-form .form-control {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            border: 2px solid #e5e7eb; /* Gris très clair */
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8fafc; /* Gris très très clair */
        }

        .login-form .form-control:focus {
            outline: none;
            border-color: #1e3a8a; /* Bleu foncé principal */
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
            background: white;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 2.7rem;
            color: #9ca3af; /* Gris clair */
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .login-form .form-control:focus + .input-icon {
            color: #1e3a8a; /* Bleu foncé principal */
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
            color: #4b5563;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 2px solid #e5e7eb;
            cursor: pointer;
            accent-color: #1e3a8a; /* Bleu foncé principal */
        }

        .forgot-password {
            color: #1e3a8a; /* Bleu foncé principal */
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .forgot-password:hover {
            color: #3b82f6; /* Bleu clair */
            text-decoration: underline;
        }

        /* Bouton de connexion avec bleu */
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); /* Bleu foncé -> Bleu moyen */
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
            box-shadow: 0 8px 25px rgba(30, 58, 138, 0.3);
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
            background: #f8fafc; /* Gris très très clair */
            border-top: 1px solid #e5e7eb;
        }

        .login-footer p {
            margin: 0;
            color: #6b7280; /* Gris moyen */
            font-size: 0.85rem;
        }

        .login-footer a {
            color: #1e3a8a; /* Bleu foncé principal */
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #3b82f6; /* Bleu clair */
            text-decoration: underline;
        }

        /* Alertes avec couleurs bleues */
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
            background: rgba(239, 68, 68, 0.1); /* Rouge clair */
            color: #dc2626; /* Rouge foncé */
            border-left: 4px solid #ef4444; /* Rouge */
        }

        .login-alert-success {
            background: rgba(16, 185, 129, 0.1); /* Vert clair */
            color: #059669; /* Vert foncé */
            border-left: 4px solid #10b981; /* Vert */
        }

        /* Validation des champs */
        .form-control.is-invalid {
            border-color: #ef4444; /* Rouge */
            background: #fef2f2; /* Rouge très clair */
        }

        .form-control.is-valid {
            border-color: #10b981; /* Vert */
            background: #f0fdf4; /* Vert très clair */
        }

        .invalid-feedback {
            color: #dc2626; /* Rouge foncé */
            font-size: 0.8rem;
            margin-top: 0.5rem;
            display: block;
        }

        .valid-feedback {
            color: #059669; /* Vert foncé */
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
                               class="form-control @error('email') ? 'is-invalid' : ''" 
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
                               class="form-control @error('password') ? 'is-invalid' : ''" 
                               placeholder="••••••••••" 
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
</body>
</html>