<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Notícia</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"; rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background-color: #8205ff !important;
        }
        .btn-primary {
            background-color: #8205ff;
            border-color: #8205ff;
        }
        .btn-primary:hover {
            background-color: #6b04cc;
            border-color: #6b04cc;
        }
    </style>
</head>
<body>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-12">
                <div class="card shadow-sm rounded">
                    <div class="card-header text-white">
                        <h5 class="mb-0">Cadastrar Notícia</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('cadastra_produto') }}" method="POST">
                            @csrf

                            <!-- Título -->
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título da Notícia</label>
                                <input type="text" name="titulo" id="titulo" class="form-control form-control-sm"
                                    placeholder="Digite o título da notícia" required>
                            </div>

                            <!-- Jornalista -->
                            <div class="mb-3">
                                <label for="jornalista" class="form-label">Nome do Autor</label>
                                <input type="text" name="autor" id="autor" class="form-control form-control-sm"
                                    placeholder="Digite o nome do jornalista" required>
                            </div>

  				 
                            <div class="mb-3">
                                <label for="jornalista" class="form-label">Categoria </label>
                                <input type="text" name="categoria" id="categoria" class="form-control form-control-sm"
                                    placeholder="Digite o nome do jornalista" required>
                            </div>



                            <!-- Corpo -->
                            <div class="mb-3">
                                <label for="corpo" class="form-label">Corpo da Notícia</label>
                                <textarea name="conteudo" id="conteudo" class="form-control form-control-sm" rows="5"
                                    placeholder="Escreva a notícia aqui..." required></textarea>
                            </div>

                            <!-- Botão -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-sm">Salvar Notícia</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS (Bundle com Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>;
</body>
</html>