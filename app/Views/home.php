<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Delivery Express' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <!-- Header com nome da loja + botão carrinho -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-shop"></i> Delivery Express
            </a>
            
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-light position-relative" id="btn-carrinho" data-bs-toggle="modal" data-bs-target="#modalCarrinho">
                    <i class="bi bi-cart3"></i> Carrinho
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="carrinho-contador" style="display: none;">
                        0
                    </span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Container Principal -->
    <div class="container my-4">
        
        <!-- Título Principal -->
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary">Nosso Cardápio</h1>
            <p class="lead text-muted">Escolha seus pratos favoritos e adicione ao carrinho</p>
        </div>

        <?php if (empty($produtosPorCategoria)): ?>
            <!-- Estado vazio -->
            <div class="text-center py-5">
                <i class="bi bi-shop text-muted" style="font-size: 4rem;"></i>
                <h3 class="text-muted mt-3">Cardápio em breve!</h3>
                <p class="text-muted">Estamos preparando nossos deliciosos produtos para você.</p>
            </div>
        <?php else: ?>
            <!-- Cards dos produtos por categoria -->
            <?php foreach ($produtosPorCategoria as $categoriaId => $dadosCategoria): ?>
                <div class="mb-5">
                    <!-- Título da Categoria -->
                    <div class="row">
                        <div class="col">
                            <h2 class="h3 mb-4 text-primary border-bottom pb-2">
                                <i class="bi bi-tag-fill"></i> <?= esc($dadosCategoria['categoria']) ?>
                            </h2>
                        </div>
                    </div>

                    <!-- Cards dos Produtos -->
                    <div class="row g-4">
                        <?php foreach ($dadosCategoria['produtos'] as $produto): ?>
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100 shadow-sm border-0">
                                    <!-- Corpo do Card -->
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title text-dark"><?= esc($produto['nome']) ?></h5>
                                        
                                        <div class="mt-auto">
                                            <!-- Preço -->
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="h4 text-success fw-bold mb-0">
                                                    R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                                </span>
                                                <small class="text-muted">ID: <?= $produto['id'] ?></small>
                                            </div>
                                            
                                            <!-- Botão Adicionar -->
                                            <button class="btn btn-primary w-100 btn-adicionar" 
                                                    data-id="<?= $produto['id'] ?>"
                                                    data-nome="<?= esc($produto['nome']) ?>"
                                                    data-preco="<?= $produto['preco'] ?>">
                                                <i class="bi bi-cart-plus"></i> Adicionar ao Carrinho
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Botão fixo para abrir carrinho (mobile) -->
            <div class="d-lg-none position-fixed bottom-0 start-0 w-100 p-3" style="z-index: 1000;">
                <button class="btn btn-success w-100 btn-lg" id="btn-carrinho-mobile" data-bs-toggle="modal" data-bs-target="#modalCarrinho" style="display: none;">
                    <i class="bi bi-cart-check"></i> Ver Carrinho (<span id="carrinho-total-mobile">R$ 0,00</span>)
                </button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal do Carrinho -->
    <div class="modal fade" id="modalCarrinho" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-cart3"></i> Meu Carrinho
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <!-- Lista de itens do carrinho -->
                    <div id="carrinho-itens">
                        <div class="text-center py-5 text-muted" id="carrinho-vazio">
                            <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                            <h5 class="mt-3">Carrinho vazio</h5>
                            <p>Adicione produtos do nosso cardápio</p>
                        </div>
                    </div>
                    
                    <!-- Total do carrinho -->
                    <div id="carrinho-total-container" style="display: none;">
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Total:</h5>
                            <h4 class="text-success fw-bold mb-0" id="carrinho-total">R$ 0,00</h4>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Continuar Comprando
                    </button>
                    <button type="button" class="btn btn-success" id="btn-finalizar" style="display: none;" onclick="finalizarPedido()">
                        <i class="bi bi-check-circle"></i> Finalizar Pedido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

        document.addEventListener('click', function(e) {
            let btnAdicionar = null;
            
            if (e.target.classList.contains('btn-adicionar')) {
                btnAdicionar = e.target;
            } else if (e.target.parentElement && e.target.parentElement.classList.contains('btn-adicionar')) {
                btnAdicionar = e.target.parentElement;
            } else {
                // Buscar nos elementos pais até encontrar o botão
                let elemento = e.target;
                while (elemento && elemento !== document) {
                    if (elemento.classList.contains('btn-adicionar')) {
                        btnAdicionar = elemento;
                        break;
                    }
                    elemento = elemento.parentElement;
                }
            }
            
            if (btnAdicionar) {
                e.preventDefault();
                
                const produtoId = btnAdicionar.dataset.id;
                const produtoNome = btnAdicionar.dataset.nome;
                const produtoPreco = parseFloat(btnAdicionar.dataset.preco);
                
                console.log('Adicionando produto:', {id: produtoId, nome: produtoNome, preco: produtoPreco});
                
                if (produtoId && produtoNome && !isNaN(produtoPreco)) {
                    adicionarAoCarrinho(produtoId, produtoNome, produtoPreco);
                } else {
                    console.error('Dados do produto inválidos:', {id: produtoId, nome: produtoNome, preco: produtoPreco});
                }
                return;
            }

            if (e.target.classList.contains('btn-remover') || 
                (e.target.parentElement && e.target.parentElement.classList.contains('btn-remover'))) {
                
                const btn = e.target.classList.contains('btn-remover') ? e.target : e.target.parentElement;
                const produtoId = btn.dataset.id;
                
                if (produtoId) {
                    console.log('Removendo produto ID:', produtoId);
                    removerDoCarrinho(produtoId);
                }
                return;
            }
            if (e.target.classList.contains('btn-diminuir')) {
                const produtoId = e.target.dataset.id;
                const item = carrinho.find(item => String(item.id) === String(produtoId));
                
                if (item) {
                    alterarQuantidade(produtoId, item.quantidade - 1);
                }
                return;
            }
            
            // Botão aumentar quantidade
            if (e.target.classList.contains('btn-aumentar')) {
                const produtoId = e.target.dataset.id;
                const item = carrinho.find(item => String(item.id) === String(produtoId));
                
                if (item) {
                    alterarQuantidade(produtoId, item.quantidade + 1);
                }
                return;
            }
        });
        
        function adicionarAoCarrinho(id, nome, preco) {
            // Converter ID para string para evitar problemas de comparação
            id = String(id);
            
            // Verificar se produto já existe no carrinho
            const itemExistente = carrinho.find(item => String(item.id) === id);
            
            if (itemExistente) {
                itemExistente.quantidade += 1;
            } else {
                carrinho.push({
                    id: id,
                    nome: nome,
                    preco: parseFloat(preco),
                    quantidade: 1
                });
            }
            
            console.log('Carrinho atual:', carrinho);
            atualizarCarrinho();
            salvarCarrinho();
            mostrarToast(`${nome} adicionado ao carrinho!`, 'success');
        }
        
        function removerDoCarrinho(id) {
            id = String(id);
            const itemRemovido = carrinho.find(item => String(item.id) === id);
            
            if (itemRemovido) {
                carrinho = carrinho.filter(item => String(item.id) !== id);
                atualizarCarrinho();
                salvarCarrinho();
                mostrarToast(`${itemRemovido.nome} removido do carrinho!`, 'info');
                console.log('Item removido:', itemRemovido);
            }
        }
        
        function alterarQuantidade(id, novaQuantidade) {
            id = String(id);
            const item = carrinho.find(item => String(item.id) === id);
            if (item) {
                if (novaQuantidade <= 0) {
                    removerDoCarrinho(id);
                } else {
                    item.quantidade = novaQuantidade;
                    atualizarCarrinho();
                    salvarCarrinho();
                }
            }
        }
        
        function atualizarCarrinho() {
            console.log('Atualizando carrinho:', carrinho);
            
            const contador = document.getElementById('carrinho-contador');
            const itensContainer = document.getElementById('carrinho-itens');
            const carrinhoVazio = document.getElementById('carrinho-vazio');
            const totalContainer = document.getElementById('carrinho-total-container');
            const totalElement = document.getElementById('carrinho-total');
            const btnFinalizar = document.getElementById('btn-finalizar');
            const btnCarrinhoMobile = document.getElementById('btn-carrinho-mobile');
            const totalMobile = document.getElementById('carrinho-total-mobile');
            
            const totalItens = carrinho.reduce((sum, item) => sum + item.quantidade, 0);
            const totalValor = carrinho.reduce((sum, item) => sum + (item.preco * item.quantidade), 0);
            
            if (contador) {
                if (totalItens > 0) {
                    contador.textContent = totalItens;
                    contador.style.display = 'inline';
                    contador.classList.remove('d-none');
                } else {
                    contador.style.display = 'none';
                    contador.classList.add('d-none');
                    contador.textContent = '0';
                }
            }
            
            if (itensContainer) {
                if (carrinho.length === 0) {
                    if (carrinhoVazio) carrinhoVazio.style.display = 'block';
                    if (totalContainer) totalContainer.style.display = 'none';
                    if (btnFinalizar) btnFinalizar.style.display = 'none';
                    if (btnCarrinhoMobile) btnCarrinhoMobile.style.display = 'none';
                    itensContainer.innerHTML = '';
                } else {
                    if (carrinhoVazio) carrinhoVazio.style.display = 'none';
                    if (totalContainer) totalContainer.style.display = 'block';
                    if (btnFinalizar) btnFinalizar.style.display = 'inline-block';
                    if (btnCarrinhoMobile) btnCarrinhoMobile.style.display = 'block';
                    
                    let html = '';
                    carrinho.forEach(item => {
                        const subtotal = item.preco * item.quantidade;
                        html += `
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">${item.nome}</h6>
                                    <small class="text-muted">R$ ${item.preco.toFixed(2).replace('.', ',')} cada</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <button class="btn btn-sm btn-outline-secondary btn-diminuir" data-id="${item.id}">-</button>
                                    <span class="mx-2 fw-bold">${item.quantidade}</span>
                                    <button class="btn btn-sm btn-outline-secondary btn-aumentar" data-id="${item.id}">+</button>
                                    <span class="ms-3 fw-bold">R$ ${subtotal.toFixed(2).replace('.', ',')}</span>
                                    <button class="btn btn-sm btn-outline-danger ms-2 btn-remover" data-id="${item.id}" title="Remover">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                    
                    itensContainer.innerHTML = html;
                }
            }
            
            const totalFormatado = `R$ ${totalValor.toFixed(2).replace('.', ',')}`;
            if (totalElement) {
                totalElement.textContent = totalFormatado;
            }
            if (totalMobile) {
                totalMobile.textContent = totalFormatado;
            }
        }
        
        function finalizarPedido() {
            if (carrinho.length === 0) {
                mostrarToast('Adicione produtos ao carrinho primeiro!', 'warning');
                return;
            }
            
            // Redirecionar para página de pedido
            window.location.href = '/pedido';
        }
        
        function mostrarToast(mensagem, tipo = 'success') {
            // Criar toast simples
            const toastContainer = document.createElement('div');
            toastContainer.className = `alert alert-${tipo} position-fixed top-0 end-0 m-3`;
            toastContainer.style.zIndex = '9999';
            toastContainer.innerHTML = mensagem;
            
            document.body.appendChild(toastContainer);
            
            // Remover após 3 segundos
            setTimeout(() => {
                document.body.removeChild(toastContainer);
            }, 3000);
        }
        
        function salvarCarrinho() {
            localStorage.setItem('carrinho', JSON.stringify(carrinho));
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Carrinho carregado:', carrinho);
            atualizarCarrinho();
        });
        


        // Função debug para limpar carrinho (temporária)
        window.limparCarrinho = function() {
            carrinho = [];
            localStorage.removeItem('carrinho');
            atualizarCarrinho();
            console.log('Carrinho limpo!');
        };
    </script>
</body>
</html>