<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Padaria Pão Quentinho</title>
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
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --gray: #6c757d;
            --gray-light: #e9ecef;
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
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, var(--primary), var(--dark));
            color: white;
            transition: all 0.3s;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h2 {
            font-size: 22px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-header h2 i {
            margin-right: 10px;
            color: var(--light);
        }

        .sidebar-header p {
            font-size: 12px;
            opacity: 0.8;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 3px solid var(--secondary);
        }

        .menu-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .menu-item span {
            font-size: 14px;
        }

        .menu-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 15px 20px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 100;
        }

        .search-bar {



































































































            ,3
            position: relative;
            width: 300px;
        }

        .search-bar input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid var(--gray-light);
            border-radius: 30px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 2px rgba(217, 164, 102, 0.2);
        }

        .search-bar i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .user-menu {
            display: flex;
            align-items: center;
            position: relative;
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-right: 15px;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(to right, var(--secondary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 10px;
        }

        .user-details h4 {
            font-size: 14px;
            font-weight: 600;
        }

        .user-details p {
            font-size: 12px;
            color: var(--gray);
        }

        .notification-icon {
            position: relative;
            margin-right: 20px;
            color: var(--gray);
            cursor: pointer;
        }

        .notification-icon i {
            font-size: 20px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 200px;
            padding: 10px 0;
            margin-top: 10px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .dropdown-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: var(--gray);
            text-decoration: none;
            transition: all 0.3s;
        }

        .dropdown-item:hover {
            background: var(--lighter);
            color: var(--primary);
        }

        .dropdown-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .dropdown-divider {
            height: 1px;
            background: var(--gray-light);
            margin: 5px 0;
        }

        /* Content Area */
        .content-area {
            padding: 25px;
            flex: 1;
            overflow-y: auto;
        }

        .welcome-banner {
            background: linear-gradient(to right, var(--primary), var(--accent));
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.2);
        }

        .welcome-banner h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .welcome-banner p {
            opacity: 0.9;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 24px;
        }

        .stat-card:nth-child(1) .stat-icon {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .stat-card:nth-child(2) .stat-icon {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: rgba(217, 164, 102, 0.1);
            color: var(--accent);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }

        .stat-info h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .stat-info p {
            font-size: 14px;
            color: var(--gray);
        }

        .content-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            overflow: hidden;
        }

        .section-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary);
        }

        .section-header a {
            color: var(--accent);
            text-decoration: none;
            font-size: 14px;
        }

        .section-header a:hover {
            text-decoration: underline;
        }

        .section-content {
            padding: 20px;
        }

        .order-list {
            list-style: none;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-light);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-info h4 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .order-info p {
            font-size: 14px;
            color: var(--gray);
        }

        .order-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .status-completed {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .status-processing {
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .product-card {
            border: 1px solid var(--gray-light);
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            height: 140px;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: var(--accent);
        }

        .product-info {
            padding: 15px;
        }

        .product-info h4 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .product-info p {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 10px;
        }

        .product-price {
            font-weight: 600;
            color: var(--primary);
            font-size: 18px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: var(--primary);
            font-size: 20px;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            color: var(--gray);
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--primary);
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--gray-light);
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--secondary);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark);
        }

        .btn-secondary {
            background: var(--gray-light);
            color: var(--gray);
            margin-right: 10px;
        }

        .btn-secondary:hover {
            background: #d1d1d1;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header h2 span, 
            .sidebar-header p,
            .menu-item span {
                display: none;
            }
            
            .menu-item {
                justify-content: center;
                padding: 15px;
            }
            
            .menu-item i {
                margin-right: 0;
                font-size: 20px;
            }
            
            .search-bar {
                width: 200px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                padding: 10px 0;
            }
            
            .menu-item {
                flex-direction: column;
                padding: 10px 15px;
                min-width: 80px;
                border-left: none;
                border-bottom: 3px solid transparent;
            }
            
            .menu-item:hover, .menu-item.active {
                border-left: none;
                border-bottom: 3px solid var(--secondary);
            }
            
            .menu-item i {
                margin-right: 0;
                margin-bottom: 5px;
                font-size: 20px;
            }
            
            .menu-divider {
                display: none;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .product-grid {
                grid-template-columns: 1fr;
            }
            
            .user-details {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-bread-slice"></i> <span>Padaria Pão Quentinho</span></h2>
                <p>Dashboard</p>
            </div>
            
            <div class="sidebar-menu">
                <a href="#" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Início</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-shopping-basket"></i>
                    <span>Pedidos</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-utensils"></i>
                    <span>Produtos</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Clientes</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Relatórios</span>
                </a>
                
                <div class="menu-divider"></div>
                
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span>Ajuda</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Pesquisar...">
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    
                    <div class="user-info" id="userMenuToggle">
                        <div class="user-avatar">JP</div>
                        <div class="user-details">
                            <h4>João da Silva</h4>
                            <p>Administrador</p>
                        </div>
                        <i class="fas fa-chevron-down" style="margin-left: 10px; color: var(--gray);"></i>
                    </div>
                    
                    <!-- Dropdown Menu -->
                    <div class="dropdown-menu" id="userDropdown">
                        <a href="#" class="dropdown-item" id="profileBtn">
                            <i class="fas fa-user"></i>
                            <span>Meu Perfil</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Configurações</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                            @csrf
                            <a href="#" class="dropdown-item" id="logoutBtn">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Sair</span>
                            </a>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content-area">
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <h1>Bem-vindo de volta, João!</h1>
                    <p>Hoje é <?php echo date('d/m/Y'); ?>. Aqui está o resumo das suas atividades.</p>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-basket"></i>
                        </div>
                        <div class="stat-info">
                            <h3>42</h3>
                            <p>Pedidos Hoje</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3>R$ 1.248,50</h3>
                            <p>Faturamento do Dia</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>28</h3>
                            <p>Novos Clientes</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="stat-info">
                            <h3>15</h3>
                            <p>Produtos em Estoque</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="content-section">
                    <div class="section-header">
                        <h3>Pedidos Recentes</h3>
                        <a href="#">Ver todos</a>
                    </div>
                    <div class="section-content">
                        <ul class="order-list">
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Pedido #00125</h4>
                                    <p>Pão Francês, Bolo de Chocolate, Café</p>
                                </div>
                                <div class="order-status status-completed">Entregue</div>
                            </li>
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Pedido #00124</h4>
                                    <p>Pão de Queijo, Croissant, Suco de Laranja</p>
                                </div>
                                <div class="order-status status-processing">Preparando</div>
                            </li>
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Pedido #00123</h4>
                                    <p>Baguete, Torta de Frango, Cappuccino</p>
                                </div>
                                <div class="order-status status-pending">Pendente</div>
                            </li>
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Pedido #00122</h4>
                                    <p>Pão Integral, Rosca Doce, Chá Verde</p>
                                </div>
                                <div class="order-status status-completed">Entregue</div>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Popular Products -->
                <div class="content-section">
                    <div class="section-header">
                        <h3>Produtos Populares</h3>
                        <a href="#">Ver todos</a>
                    </div>
                    <div class="section-content">
                        <div class="product-grid">
                            <div class="product-card">
                                <div class="product-image">
                                    <i class="fas fa-bread-slice"></i>
                                </div>
                                <div class="product-info">
                                    <h4>Pão Francês</h4>
                                    <p>Pão tradicional da padaria</p>
                                    <div class="product-price">R$ 0,50</div>
                                </div>
                            </div>
                            <div class="product-card">
                                <div class="product-image">
                                    <i class="fas fa-cookie"></i>
                                </div>
                                <div class="product-info">
                                    <h4>Bolo de Chocolate</h4>
                                    <p>Fatia de bolo caseiro</p>
                                    <div class="product-price">R$ 7,90</div>
                                </div>
                            </div>
                            <div class="product-card">
                                <div class="product-image">
                                    <i class="fas fa-coffee"></i>
                                </div>
                                <div class="product-info">
                                    <h4>Café Especial</h4>
                                    <p>Café premium da casa</p>
                                    <div class="product-price">R$ 4,50</div>
                                </div>
                            </div>
                            <div class="product-card">
                                <div class="product-image">
                                    <i class="fas fa-cheese"></i>
                                </div>
                                <div class="product-info">
                                    <h4>Pão de Queijo</h4>
                                    <p>Unidade - quentinho</p>
                                    <div class="product-price">R$ 1,20</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal" id="profileModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Meu Perfil</h3>
                <button class="close-modal">&times;</button>
            </div>
            <form id="profileForm">
                <div class="form-group">
                    <label for="profileName">Nome Completo</label>
                    <input type="text" id="profileName" value="João da Silva">
                </div>
                <div class="form-group">
                    <label for="profileEmail">E-mail</label>
                    <input type="email" id="profileEmail" value="joao@padariapaoquentinho.com">
                </div>
                <div class="form-group">
                    <label for="profilePhone">Telefone</label>
                    <input type="tel" id="profilePhone" value="(11) 99999-9999">
                </div>
                <div class="form-group">
                    <label for="profileRole">Cargo</label>
                    <input type="text" id="profileRole" value="Administrador" disabled>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary close-modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="modal" id="logoutModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirmar Saída</h3>
                <button class="close-modal">&times;</button>
            </div>
            <p>Tem certeza que deseja sair do sistema?</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary close-modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmLogout">Sair</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elementos do DOM
            const userMenuToggle = document.getElementById('userMenuToggle');
            const userDropdown = document.getElementById('userDropdown');
            const profileBtn = document.getElementById('profileBtn');
            const logoutBtn = document.getElementById('logoutBtn');
            const profileModal = document.getElementById('profileModal');
            const logoutModal = document.getElementById('logoutModal');
            const closeModalButtons = document.querySelectorAll('.close-modal');
            const confirmLogout = document.getElementById('confirmLogout');
            const logoutForm = document.getElementById('logoutForm');
            const profileForm = document.getElementById('profileForm');

            // Alternar dropdown do usuário
            userMenuToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdown.classList.toggle('active');
            });

            // Fechar dropdown ao clicar fora
            document.addEventListener('click', function() {
                userDropdown.classList.remove('active');
            });

            // Prevenir que o dropdown feche ao clicar nele
            userDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });

            // Abrir modal de perfil
            profileBtn.addEventListener('click', function(e) {
                e.preventDefault();
                userDropdown.classList.remove('active');
                profileModal.classList.add('active');
            });

            // Abrir modal de logout
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                userDropdown.classList.remove('active');
                logoutModal.classList.add('active');
            });

            // Fechar modais
            closeModalButtons.forEach(button => {
                button.addEventListener('click', function() {
                    profileModal.classList.remove('active');
                    logoutModal.classList.remove('active');
                });
            });

            // Confirmar logout
            confirmLogout.addEventListener('click', function() {
                // Em um ambiente Laravel, isso enviaria o formulário de logout
                logoutForm.submit();
                
                // Para demonstração, apenas redirecionamos para a página de login
                window.location.href = 'login';
            });

            // Salvar perfil
            profileForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Aqui você enviaria os dados para o servidor
                alert('Perfil atualizado com sucesso!');
                profileModal.classList.remove('active');
            });

            // Atualizar data e hora
            function updateDateTime() {
                const now = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                const dateString = now.toLocaleDateString('pt-BR', options);
                document.querySelector('.welcome-banner p').textContent = 
                    `Hoje é ${dateString}. Aqui está o resumo das suas atividades.`;
            }
            
            updateDateTime();
            
            // Simular notificações
            const notificationIcon = document.querySelector('.notification-icon');
            const notificationBadge = document.querySelector('.notification-badge');
            
            notificationIcon.addEventListener('click', function() {
                alert('Você tem 3 notificações:\n- Novo pedido recebido\n- Estoque de farinha baixo\n- Cliente novo cadastrado');
                notificationBadge.textContent = '0';
                notificationBadge.style.display = 'none';
            });
            
            // Menu responsivo
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>