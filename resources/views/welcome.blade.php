<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Padaria Sabor & Arte</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #8B4513;
            --secondary: #d9a466;
            --accent: #a67c52;
            --light: #f5e3c8;
            --lighter: #fefbf6;
            --dark: #5a3921;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --success: #28a745;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .header-nav {
            background: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 28px;
            color: var(--primary);
        }

        .logo h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        /* Botões Melhorados */
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
            border: 2px solid;
            cursor: pointer;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--dark);
            border-color: var(--dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(139, 69, 19, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(139, 69, 19, 0.3);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-secondary:hover {
            background: var(--lighter);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(139, 69, 19, 0.15);
        }

        .btn-secondary:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(139, 69, 19, 0.15);
        }

        .btn-success {
            background: var(--success);
            color: white;
            border-color: var(--success);
        }

        .btn-success:hover {
            background: #218838;
            border-color: #1e7e34;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(40, 167, 69, 0.3);
        }

        .btn-success:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
        }

        /* Efeito de ripple nos botões */
        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }

        .btn:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 60px 0;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(139, 69, 19, 0.3);
        }

        .hero-section h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: flex-start;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 24px;
            background: rgba(139, 69, 19, 0.1);
            color: var(--primary);
            flex-shrink: 0;
        }

        .feature-info h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .feature-info p {
            color: var(--gray);
            line-height: 1.6;
        }

        /* Products Section */
        .products-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            overflow: hidden;
        }

        .section-header {
            padding: 25px 30px;
            border-bottom: 1px solid var(--gray-light);
        }

        .section-header h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--primary);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            padding: 30px;
        }

        .product-card {
            background: white;
            border: 1px solid var(--gray-light);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .product-image {
            height: 160px;
            background: linear-gradient(45deg, var(--light), var(--lighter));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: var(--accent);
        }

        .product-info {
            padding: 20px;
        }

        .product-info h4 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .product-info p {
            color: var(--gray);
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .product-price {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.3rem;
        }

        /* Info Section */
        .info-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 40px;
        }

        .info-section h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .info-section p {
            color: var(--gray);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-card {
            background: var(--lighter);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid var(--secondary);
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-card p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
            margin-top: 40px;
        }

        footer p {
            color: var(--gray);
            margin-bottom: 5px;
        }

        /* Responsividade Melhorada */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-buttons {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .hero-section {
                padding: 40px 20px;
            }
            
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .hero-section p {
                font-size: 1rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .feature-card {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }
            
            .feature-icon {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
                padding: 20px;
            }
            
            .info-section {
                padding: 20px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero-section h1 {
                font-size: 1.8rem;
            }
            
            .feature-card, .product-card {
                padding: 15px;
            }
            
            .section-header {
                padding: 20px;
            }
            
            .section-header h2 {
                font-size: 1.5rem;
            }
            
            .nav-buttons {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header com navegação -->
        <header class="header-nav">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-bread-slice"></i>
                    <h1>Padaria Sabor & Arte</h1>
                </div>
                
                <nav class="nav-buttons">
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-tachometer-alt"></i> Painel
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-success">
                        <i class="fas fa-user-plus"></i> Cadastrar
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i> Entrar
                    </a>
                </nav>
            </div>
        </header>

        <!-- Conteúdo Principal -->
        <main>
            <!-- Seção Hero -->
            <section class="hero-section">
                <h1>Bem-vindo à Padaria Sabor & Arte</h1>
                <p>Descubra o sabor autêntico dos nossos pães fresquinhos, bolos artesanais e muito mais. Feito com carinho todos os dias.</p>
            </section>

            <!-- Seção de Destaques -->
            <section class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bread-slice"></i>
                    </div>
                    <div class="feature-info">
                        <h3>Pães Artesanais</h3>
                        <p>Nossos pães são feitos com ingredientes selecionados e fermentação natural, garantindo sabor e qualidade incomparáveis.</p>
                    </div>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-birthday-cake"></i>
                    </div>
                    <div class="feature-info">
                        <h3>Bolos Caseiros</h3>
                        <p>Deliciosos bolos preparados com receitas tradicionais e muito carinho. Perfeitos para qualquer ocasião.</p>
                    </div>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div class="feature-info">
                        <h3>Café Especial</h3>
                        <p>Desfrute do nosso café premium, torrado e moído na hora, acompanhando perfeitamente nossos produtos.</p>
                    </div>
                </div>
            </section>

            <!-- Seção de Produtos Populares -->
            <section class="products-section">
                <div class="section-header">
                    <h2>Nossos Produtos Populares</h2>
                </div>
                <div class="products-grid">
                    <div class="product-card">
                        <div class="product-image">
                            <i class="fas fa-bread-slice"></i>
                        </div>
                        <div class="product-info">
                            <h4>Pão Francês</h4>
                            <p>Pão tradicional crocante por fora e macio por dentro</p>
                            <div class="product-price">R$ 0,60</div>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <div class="product-image">
                            <i class="fas fa-cookie"></i>
                        </div>
                        <div class="product-info">
                            <h4>Bolo de Chocolate</h4>
                            <p>Fatia de bolo caseiro com cobertura cremosa</p>
                            <div class="product-price">R$ 8,50</div>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <div class="product-image">
                            <i class="fas fa-cheese"></i>
                        </div>
                        <div class="product-info">
                            <h4>Pão de Queijo</h4>
                            <p>Unidade - quentinho e irresistível</p>
                            <div class="product-price">R$ 1,50</div>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <div class="product-image">
                            <i class="fas fa-croissant"></i>
                        </div>
                        <div class="product-info">
                            <h4>Croissant</h4>
                            <p>Folhado crocante com manteiga da melhor qualidade</p>
                            <div class="product-price">R$ 4,90</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Seção de Informações -->
            <section class="info-section">
                <h2>Sobre a Padaria Sabor & Arte</h2>
                <p>Há mais de 20 anos servindo a comunidade com produtos de alta qualidade. Nossa missão é proporcionar momentos especiais através do sabor autêntico da padaria tradicional.</p>
                
                <div class="stats-cards">
                    <div class="stat-card">
                        <h3>20+</h3>
                        <p>Anos de Experiência</p>
                    </div>
                    <div class="stat-card">
                        <h3>50+</h3>
                        <p>Produtos Artesanais</p>
                    </div>
                    <div class="stat-card">
                        <h3>1000+</h3>
                        <p>Clientes Satisfeitos</p>
                    </div>
                </div>
                
                <div style="margin-top: 25px;">
                    <h3>Horário de Funcionamento:</h3>
                    <p>Segunda a Sábado: 6h às 20h<br>
                    Domingos e Feriados: 7h às 14h</p>
                    
                    <div style="margin-top: 20px; display: flex; gap: 15px; flex-wrap: wrap;">
                        <a href="tel:+551199999999" class="btn btn-primary">
                            <i class="fas fa-phone"></i> (11) 9999-9999
                        </a>
                        <a href="https://maps.google.com" target="_blank" class="btn btn-secondary">
                            <i class="fas fa-map-marker-alt"></i> Rua das Flores, 123 - Centro
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <!-- Rodapé -->
        <footer>
            <p>&copy; <span id="current-year"></span> Padaria Sabor & Arte. Todos os direitos reservados.</p>
            <p style="font-size: 0.8rem; margin-top: 10px;">Desenvolvido com ❤️ para amantes de boa padaria</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Atualizar ano no rodapé
            document.getElementById('current-year').textContent = new Date().getFullYear();
            
            // Adicionar efeitos de interação
            const cards = document.querySelectorAll('.feature-card, .product-card');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s ease';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transition = 'all 0.3s ease';
                });
            });
        });
    </script>
</body>
</html>