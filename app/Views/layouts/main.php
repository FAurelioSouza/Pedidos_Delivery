<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Delivery Express' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        .navbar-brand {
            font-weight: bold;
            color: #dc3545 !important;
        }
        .btn-delivery {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }
        .btn-delivery:hover {
            background-color: #bb2d3b;
            border-color: #bb2d3b;
        }
        .footer {
            background-color: #343a40;
            color: white;
            margin-top: auto;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-truck"></i> Delivery Express
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cardapio">Cardápio</a>
                    </li>
                </ul>
                
                <div class="navbar-nav">
                    <button class="btn btn-outline-light me-2" type="button" data-bs-toggle="modal" data-bs-target="#carrinhoModal">
                        <i class="bi bi-cart3"></i> Carrinho <span class="badge bg-danger" id="cart-count">0</span>
                    </button>
                    <a class="nav-link" href="/admin">Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-4">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Content Slot -->
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Modal do Carrinho -->
    <div class="modal fade" id="carrinhoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-cart3"></i> Seu Carrinho
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="carrinho-itens">
                        <p class="text-muted text-center">Seu carrinho está vazio</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="me-auto">
                        <h5>Total: <span id="carrinho-total">R$ 0,00</span></h5>
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Continuar Comprando</button>
                    <button type="button" class="btn btn-delivery" id="btn-finalizar" onclick="finalizarPedido()" disabled>
                        Finalizar Pedido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer py-3">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-6">
                    <h6>Delivery Express</h6>
                    <p class="mb-0">Entrega rápida e comida deliciosa!</p>
                </div>
                <div class="col-md-6">
                    <h6>Contato</h6>
                    <p class="mb-0">
                        <i class="bi bi-telephone"></i> (11) 99999-9999 <br>
                        <i class="bi bi-geo-alt"></i> São Paulo - SP
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Carrinho JS -->
    <script>
        // Sistema básico de carrinho
        let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
        
        function adicionarAoCarrinho(produto) {
            const itemExistente = carrinho.find(item => item.id === produto.id);
            
            if (itemExistente) {
                itemExistente.quantidade++;
            } else {
                carrinho.push({
                    id: produto.id,
                    nome: produto.nome,
                    preco: produto.preco,
                    quantidade: 1
                });
            }
            
            atualizarCarrinho();
            salvarCarrinho();
        }
        
        function removerDoCarrinho(produtoId) {
            carrinho = carrinho.filter(item => item.id !== produtoId);
            atualizarCarrinho();
            salvarCarrinho();
        }
        
        function alterarQuantidade(produtoId, novaQuantidade) {
            const item = carrinho.find(item => item.id === produtoId);
            if (item) {
                if (novaQuantidade > 0) {
                    item.quantidade = novaQuantidade;
                } else {
                    removerDoCarrinho(produtoId);
                }
            }
            atualizarCarrinho();
            salvarCarrinho();
        }
        
        function atualizarCarrinho() {
            const carrinhoItens = document.getElementById('carrinho-itens');
            const carrinhoTotal = document.getElementById('carrinho-total');
            const cartCount = document.getElementById('cart-count');
            const btnFinalizar = document.getElementById('btn-finalizar');
            
            let total = 0;
            let totalItens = 0;
            
            if (carrinho.length === 0) {
                carrinhoItens.innerHTML = '<p class="text-muted text-center">Seu carrinho está vazio</p>';
                btnFinalizar.disabled = true;
            } else {
                let html = '<div class="list-group list-group-flush">';
                
                carrinho.forEach(item => {
                    const subtotal = item.preco * item.quantidade;
                    total += subtotal;
                    totalItens += item.quantidade;
                    
                    html += `
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">${item.nome}</h6>
                                <small class="text-muted">R$ ${item.preco.toFixed(2)} cada</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <button class="btn btn-sm btn-outline-secondary me-2" onclick="alterarQuantidade(${item.id}, ${item.quantidade - 1})">-</button>
                                <span class="me-2">${item.quantidade}</span>
                                <button class="btn btn-sm btn-outline-secondary me-3" onclick="alterarQuantidade(${item.id}, ${item.quantidade + 1})">+</button>
                                <strong class="me-2">R$ ${subtotal.toFixed(2)}</strong>
                                <button class="btn btn-sm btn-outline-danger" onclick="removerDoCarrinho(${item.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                carrinhoItens.innerHTML = html;
                btnFinalizar.disabled = false;
            }
            
            carrinhoTotal.textContent = `R$ ${total.toFixed(2)}`;
            cartCount.textContent = totalItens;
        }
        
        function salvarCarrinho() {
            localStorage.setItem('carrinho', JSON.stringify(carrinho));
        }
        
        function finalizarPedido() {
            if (carrinho.length > 0) {
                window.location.href = '/pedido/finalizar';
            }
        }
        
        // Carregar carrinho ao iniciar
        document.addEventListener('DOMContentLoaded', function() {
            atualizarCarrinho();
        });
    </script>
    
    <!-- Scripts adicionais da página -->
    <?= $this->renderSection('scripts') ?>
</body>
</html>