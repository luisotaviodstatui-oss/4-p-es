<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Excluir Produto - Padaria Sabor & Arte</title>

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
            --danger: #dc3545;
            --warning: #ffc107;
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

        .btn-danger {
            background: var(--danger);
            color: white;
            border-color: var(--danger);
        }

        .btn-danger:hover {
            background: #c82333;
            border-color: #bd2130;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(220, 53, 69, 0.3);
        }

        .btn-danger:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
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
            padding: 40px 0;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(139, 69, 19, 0.3);
        }

        .hero-section h1 {
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .hero-section p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Delete Section */
        .delete-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            overflow: hidden;
        }

        .section-header {
            padding: 25px 30px;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-header i {
            font-size: 24px;
            color: var(--danger);
        }

        .section-header h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--primary);
        }

        .delete-content {
            padding: 30px;
        }

        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .warning-box i {
            font-size: 24px;
            color: var(--warning);
            margin-top: 2px;
        }

        .warning-content h3 {
            color: #856404;
            margin-bottom: 8px;
            font-size: 1.2rem;
        }

        .warning-content p {
            color: #856404;
            line-height: 1.5;
        }

        .product-preview {
            background: var(--lighter);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid var(--gray-light);
        }

        .product-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .product-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: rgba(139, 69, 19, 0.1);
            color: var(--primary);
        }

        .product-details h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .product-details p {
            color: var(--gray);
            margin-bottom: 5px;
        }

        .product-price {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.3rem;
        }

        .product-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 500;
            color: var(--dark);
        }

        .delete-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-light);
        }

        /* Loading Spinner */
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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

        /* Modal de Confirmação */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 90%;
            transform: translateY(-20px);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .modal {
            transform: translateY(0);
        }

        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .modal-header i {
            font-size: 24px;
            color: var(--danger);
        }

        .modal-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
        }

        .modal-body {
            padding: 25px;
        }

        .modal-body p {
            color: var(--gray);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        /* Toast de Notificação */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 1100;
            transform: translateX(150%);
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast-success {
            background: var(--success);
        }

        .toast-error {
            background: var(--danger);
        }

        /* Responsividade */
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
                padding: 30px 20px;
            }
            
            .hero-section h1 {
                font-size: 1.8rem;
            }
            
            .hero-section p {
                font-size: 1rem;
            }
            
            .section-header {
                padding: 20px;
            }
            
            .delete-content {
                padding: 20px;
            }
            
            .product-header {
                flex-direction: column;
                text-align: center;
            }
            
            .delete-actions {
                flex-direction: column;
            }
            
            .modal-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .hero-section h1 {
                font-size: 1.6rem;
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
            
            .product-info-grid {
                grid-template-columns: 1fr;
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
                    <h1 id="header-title">Padaria Sabor & Arte</h1>
                </div>
                
                <nav class="nav-buttons">
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary" id="dashboard-btn">
                        <i class="fas fa-tachometer-alt"></i> Painel
                    </a>
                    <a href="{{ url('/produtos') }}" class="btn btn-secondary" id="back-btn">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </nav>
            </div>
        </header>

        <!-- Conteúdo Principal -->
        <main>
            <!-- Seção Hero -->
            <section class="hero-section">
                <h1 id="page-title">Gerenciar Produtos</h1>
                <p id="page-subtitle">Administre o catálogo de produtos da padaria</p>
            </section>

            <!-- Seção de Exclusão -->
            <section class="delete-section" id="delete-section">
                <div class="section-header">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h2 id="section-title">Excluir Produto</h2>
                </div>
                
                <div class="delete-content">
                    <div class="warning-box" id="warning-box">
                        <i class="fas fa-exclamation-circle"></i>
                        <div class="warning-content">
                            <h3 id="warning-title">Atenção: Esta ação é irreversível</h3>
                            <p id="warning-text">Ao excluir este produto, ele será removido permanentemente do sistema. Esta ação não pode ser desfeita.</p>
                        </div>
                    </div>
                    
                    <div class="product-preview" id="product-preview">
                        <div class="product-header">
                            <div class="product-icon" id="product-icon">
                                <i class="fas fa-bread-slice"></i>
                            </div>
                            <div class="product-details">
                                <h3 id="product-name">Pão Francês Tradicional</h3>
                                <p id="product-description">Pão crocante por fora e macio por dentro, feito com farinha especial</p>
                                <div class="product-price" id="product-price">R$ 0,60 / unidade</div>
                            </div>
                        </div>
                        
                        <div class="product-info-grid" id="product-info-grid">
                            <div class="info-item">
                                <span class="info-label">Código do Produto</span>
                                <span class="info-value" id="product-code">PAO-001</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Categoria</span>
                                <span class="info-value" id="product-category">Pães</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Estoque Atual</span>
                                <span class="info-value" id="product-stock">48 unidades</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Data de Cadastro</span>
                                <span class="info-value" id="product-created-at">15/03/2023</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="delete-actions" id="delete-actions">
                        <a href="{{ url('/produtos') }}" class="btn btn-secondary" id="cancel-btn">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button id="delete-btn" class="btn btn-danger">
                            <i class="fas fa-trash-alt"></i> Excluir Produto
                        </button>
                    </div>
                </div>
            </section>
        </main>

        <!-- Rodapé -->
        <footer>
            <p>&copy; <span id="current-year"></span> Padaria Sabor & Arte. Todos os direitos reservados.</p>
            <p style="font-size: 0.8rem; margin-top: 10px;">Sistema de gerenciamento de produtos</p>
        </footer>
    </div>

    <!-- Modal de Confirmação -->
    <div class="modal-overlay" id="confirmation-modal">
        <div class="modal">
            <div class="modal-header">
                <i class="fas fa-exclamation-triangle"></i>
                <h3 id="modal-title">Confirmar Exclusão</h3>
            </div>
            <div class="modal-body">
                <p id="modal-text">Tem certeza que deseja excluir o produto <strong>"Pão Francês Tradicional"</strong>? Esta ação não pode ser desfeita e o produto será removido permanentemente do sistema.</p>
                <div class="modal-actions">
                    <button id="cancel-delete" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button id="confirm-delete" class="btn btn-danger">
                        <span id="delete-text">Sim, Excluir</span>
                        <div class="spinner" id="delete-spinner"></div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast de Notificação -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toast-message">Produto excluído com sucesso!</span>
    </div>

    <script>
        // Dados do produto (em um sistema real, viriam do backend)
        const productData = {
            id: 1,
            name: "Pão Francês Tradicional",
            description: "Pão crocante por fora e macio por dentro, feito com farinha especial",
            price: "R$ 0,60 / unidade",
            code: "PAO-001",
            category: "Pães",
            stock: "48 unidades",
            createdAt: "15/03/2023",
            icon: "fa-bread-slice"
        };

        document.addEventListener('DOMContentLoaded', function() {
            // Atualizar ano no rodapé
            document.getElementById('current-year').textContent = new Date().getFullYear();
            
            // Preencher dados do produto
            populateProductData();
            
            // Elementos do DOM
            const deleteBtn = document.getElementById('delete-btn');
            const modal = document.getElementById('confirmation-modal');
            const cancelDelete = document.getElementById('cancel-delete');
            const confirmDelete = document.getElementById('confirm-delete');
            const toast = document.getElementById('toast');
            const deleteSpinner = document.getElementById('delete-spinner');
            const deleteText = document.getElementById('delete-text');
            
            // Abrir modal ao clicar em excluir
            deleteBtn.addEventListener('click', function() {
                modal.classList.add('active');
            });
            
            // Fechar modal ao cancelar
            cancelDelete.addEventListener('click', function() {
                modal.classList.remove('active');
            });
            
            // Confirmar exclusão
            confirmDelete.addEventListener('click', function() {
                // Mostrar loading
                deleteText.style.display = 'none';
                deleteSpinner.style.display = 'block';
                confirmDelete.disabled = true;
                
                // Simular requisição AJAX para exclusão
                setTimeout(function() {
                    deleteProduct(productData.id);
                }, 1500);
            });
            
            // Fechar modal ao clicar fora
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('active');
                }
            });
            
            // Função para preencher dados do produto
            function populateProductData() {
                document.getElementById('product-name').textContent = productData.name;
                document.getElementById('product-description').textContent = productData.description;
                document.getElementById('product-price').textContent = productData.price;
                document.getElementById('product-code').textContent = productData.code;
                document.getElementById('product-category').textContent = productData.category;
                document.getElementById('product-stock').textContent = productData.stock;
                document.getElementById('product-created-at').textContent = productData.createdAt;
                
                // Atualizar ícone
                const productIcon = document.getElementById('product-icon');
                productIcon.innerHTML = `<i class="fas ${productData.icon}"></i>`;
                
                // Atualizar texto do modal
                document.getElementById('modal-text').innerHTML = 
                    `Tem certeza que deseja excluir o produto <strong>"${productData.name}"</strong>? Esta ação não pode ser desfeita e o produto será removido permanentemente do sistema.`;
            }
            
            // Função para excluir produto
            function deleteProduct(productId) {
                // Em um sistema real, aqui seria uma requisição AJAX
                console.log(`Excluindo produto com ID: ${productId}`);
                
                // Simular resposta do servidor
                const success = true; // Simular sucesso
                
                if (success) {
                    // Fechar modal
                    modal.classList.remove('active');
                    
                    // Mostrar toast de sucesso
                    showToast('Produto excluído com sucesso!', 'success');
                    
                    // Redirecionar após delay
                    setTimeout(function() {
                        window.location.href = '/produtos';
                    }, 2000);
                } else {
                    // Mostrar toast de erro
                    showToast('Erro ao excluir produto. Tente novamente.', 'error');
                    
                    // Resetar botão
                    resetDeleteButton();
                }
            }
            
            // Função para mostrar toast
            function showToast(message, type) {
                const toast = document.getElementById('toast');
                const toastMessage = document.getElementById('toast-message');
                
                toastMessage.textContent = message;
                toast.className = 'toast';
                toast.classList.add('show');
                
                if (type === 'success') {
                    toast.classList.add('toast-success');
                    toast.innerHTML = `<i class="fas fa-check-circle"></i><span id="toast-message">${message}</span>`;
                } else {
                    toast.classList.add('toast-error');
                    toast.innerHTML = `<i class="fas fa-exclamation-circle"></i><span id="toast-message">${message}</span>`;
                }
                
                setTimeout(function() {
                    toast.classList.remove('show');
                }, 3000);
            }
            
            // Função para resetar botão de exclusão
            function resetDeleteButton() {
                deleteText.style.display = 'inline';
                deleteSpinner.style.display = 'none';
                confirmDelete.disabled = false;
            }
            
            // Exemplo de como carregar dados de um produto específico (simulação)
            function loadProductData(productId) {
                // Em um sistema real, aqui seria uma requisição AJAX para buscar os dados do produto
                console.log(`Carregando dados do produto ID: ${productId}`);
                
                // Simular dados do backend
                const product = {
                    id: productId,
                    name: "Bolo de Chocolate",
                    description: "Bolo caseiro com cobertura de chocolate cremosa",
                    price: "R$ 8,50 / fatia",
                    code: "BOL-002",
                    category: "Bolos",
                    stock: "12 fatias",
                    createdAt: "20/04/2023",
                    icon: "fa-birthday-cake"
                };
                
                // Atualizar dados do produto
                Object.assign(productData, product);
                populateProductData();
            }
            
            // Exemplo: Carregar produto com ID 2
            // loadProductData(2);
        });
    </script>
</body>
</html>