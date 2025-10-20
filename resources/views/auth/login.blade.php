<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Padaria Pão Quentinho</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5e3c8 0%, #f8d7a9 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-image {
            flex: 1;
            background: linear-gradient(rgba(139, 69, 19, 0.7), rgba(139, 69, 19, 0.7)), 
                        url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="500" viewBox="0 0 400 500"><rect width="400" height="500" fill="%23a67c52"/><circle cx="200" cy="150" r="80" fill="%23f5e3c8"/><circle cx="200" cy="150" r="60" fill="%23d9a466"/><circle cx="200" cy="150" r="40" fill="%23f5e3c8"/><path d="M150 250 Q200 300 250 250 Q200 200 150 250" fill="%23d9a466"/><rect x="175" y="250" width="50" height="100" fill="%238B4513"/><path d="M120 350 Q200 400 280 350 L280 450 L120 450 Z" fill="%23a67c52"/></svg>');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
            text-align: center;
        }

        .login-image h2 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .login-image p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 50px;
            margin-bottom: 20px;
            color: #f5e3c8;
        }

        .login-form {
            flex: 1;
            padding: 40px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            color: #8B4513;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .login-header p {
            color: #a67c52;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .input-label {
            display: block;
            margin-bottom: 8px;
            color: #8B4513;
            font-weight: 500;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a67c52;
        }

        .text-input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e9dcc9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background-color: #fefbf6;
        }

        .text-input:focus {
            outline: none;
            border-color: #d9a466;
            box-shadow: 0 0 0 3px rgba(217, 164, 102, 0.2);
        }

        .input-error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 8px;
            accent-color: #d9a466;
        }

        .remember-me label {
            color: #a67c52;
            font-weight: normal;
            margin-bottom: 0;
        }

        .forgot-password {
            color: #d9a466;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: #8B4513;
            text-decoration: underline;
        }

        .primary-button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(to right, #d9a466, #a67c52);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(166, 124, 82, 0.3);
        }

        .primary-button:hover {
            background: linear-gradient(to right, #a67c52, #8B4513);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(166, 124, 82, 0.4);
        }

        .signup-link {
            text-align: center;
            margin-top: 25px;
            color: #a67c52;
            font-size: 14px;
        }

        .signup-link a {
            color: #d9a466;
            text-decoration: none;
            font-weight: 500;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .auth-session-status {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                max-width: 400px;
            }
            
            .login-image {
                padding: 30px 20px;
            }
            
            .login-image h2 {
                font-size: 24px;
            }
            
            .login-form {
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-image">
            <div class="logo">
                <i class="fas fa-bread-slice"></i>
            </div>
            <h2>Quatro Fornos</h2>
            <p>Há mais de 30 anos servindo qualidade e sabor</p>
            <p>Faça login para acessar sua conta e aproveitar nossas ofertas especiais!</p>
        </div>
        
        <div class="login-form">
            <div class="login-header">
                <h1>Bem-vindo de volta!</h1>
                <p>Entre com suas credenciais para acessar sua conta</p>
            </div>

            <!-- Session Status -->
            @if(session('status'))
                <div class="auth-session-status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <label class="input-label" for="email">E-mail</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input id="email" class="text-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="seu@email.com">
                    </div>
                    @if($errors->has('email'))
                        <div class="input-error">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="input-label" for="password">Senha</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input id="password" class="text-input" type="password" name="password" required autocomplete="current-password" placeholder="Sua senha">
                    </div>
                    @if($errors->has('password'))
                        <div class="input-error">
                            {{ $errors->first('password') }}
                        </div>
                    @endif
                </div>

                <!-- Remember Me -->
                <div class="remember-forgot">
                    <div class="remember-me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <label for="remember_me">Lembrar de mim</label>
                    </div>

                    @if (Route::has('password.request'))
                        <a class="forgot-password" href="{{ route('password.request') }}">
                            Esqueceu sua senha?
                        </a>
                    @endif
                </div>

                <button type="submit" class="primary-button">
                    <i class="fas fa-sign-in-alt"></i> Entrar
                </button>
            </form>

            @if (Route::has('register'))
                <div class="signup-link">
                    Não tem uma conta? <a href="{{ route('register') }}">Cadastre-se agora</a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>