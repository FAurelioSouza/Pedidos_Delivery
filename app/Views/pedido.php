<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Finalizar Pedido' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <!-- Header -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-arrow-left"></i> Delivery Express
            </a>
            <span class="navbar-text">
                <i class="bi bi-clipboard-check"></i> Finalizar Pedido
            </span>
        </div>
    </nav>

    <!-- Container Principal -->
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Mensagens de erro/sucesso -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Card do Formulário -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-lines-fill"></i> Dados para Entrega
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="formPedido" action="/pedido/finalizar" method="post">
                            <?= csrf_field() ?>
                            
                            <!-- Nome do Cliente -->
                            <div class="mb-3">
                                <label for="cliente_nome" class="form-label">
                                    <i class="bi bi-person"></i> Nome Completo *
                                </label>
                                <input type="text" 
                                       class="form-control <?= session('errors.cliente_nome') ? 'is-invalid' : '' ?>" 
                                       id="cliente_nome" 
                                       name="cliente_nome" 
                                       value="<?= old('cliente_nome') ?>"
                                       placeholder="Digite seu nome completo"
                                       maxlength="100"
                                       required>
                                
                                <?php if (session('errors.cliente_nome')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.cliente_nome') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Telefone -->
                            <div class="mb-3">
                                <label for="cliente_telefone" class="form-label">
                                    <i class="bi bi-telephone"></i> Telefone/WhatsApp *
                                </label>
                                <input type="tel" 
                                       class="form-control <?= session('errors.cliente_telefone') ? 'is-invalid' : '' ?>" 
                                       id="cliente_telefone" 
                                       name="cliente_telefone" 
                                       value="<?= old('cliente_telefone') ?>"
                                       placeholder="(11) 99999-9999"
                                       maxlength="20"
                                       required>
                                
                                <?php if (session('errors.cliente_telefone')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.cliente_telefone') ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> 
                                    Usaremos este número para confirmar e acompanhar seu pedido
                                </div>
                            </div>

                            <!-- Endereço -->
                            <div class="mb-4">
                                <label for="endereco" class="form-label">
                                    <i class="bi bi-geo-alt"></i> Endereço Completo *
                                </label>
                                <textarea class="form-control <?= session('errors.endereco') ? 'is-invalid' : '' ?>" 
                                          id="endereco" 
                                          name="endereco" 
                                          rows="3"
                                          maxlength="500"
                                          placeholder="Rua, número, complemento, bairro, cidade..."
                                          required><?= old('endereco') ?></textarea>
                                
                                <?php if (session('errors.endereco')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.endereco') ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> 
                                    Inclua referências para facilitar a entrega
                                </div>
                            </div>

                            <!-- Campo hidden para itens do carrinho -->
                            <input type="hidden" id="itens" name="itens">
                        </form>
                    </div>
                </div>

                <!-- Card do Resumo do Pedido -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-cart-check"></i> Resumo do Pedido
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Lista dos itens -->
                        <div id="resumo-itens">
                            <div class="text-center py-4 text-muted" id="carrinho-vazio">
                                <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                                <h5 class="mt-3">Carrinho vazio</h5>
                                <p>Volte ao cardápio e adicione produtos</p>
                                <a href="/" class="btn btn-primary">
                                    <i class="bi bi-arrow-left"></i> Voltar ao Cardápio
                                </a>
                            </div>
                        </div>

                        <!-- Total -->
                        <div id="resumo-total" style="display: none;">
                            <hr>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Total do Pedido:</h5>
                                <h4 class="text-success fw-bold mb-0" id="total-pedido">R$ 0,00</h4>
                            </div>
                            
                            <!-- Botões -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <a href="/" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Continuar Comprando
                                </a>
                                <button type="button" class="btn btn-success btn-lg" id="btn-finalizar-pedido">
                                    <i class="bi bi-check-circle"></i> Confirmar Pedido
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript -->
    <script>
        // Recuperar carrinho do localStorage
        let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
        
        document.addEventListener('DOMContentLoaded', function() {
            carregarResumo();
            
            // Máscara para telefone
            document.getElementById('cliente_telefone').addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = value.replace(/^(\d{2})(\d)/g, '($1) $2');
                value = value.replace(/(\d)(\d{4})$/, '$1-$2');
                e.target.value = value;
            });
            
            // Botão finalizar pedido
            document.getElementById('btn-finalizar-pedido').addEventListener('click', function() {
                if (carrinho.length === 0) {
                    alert('Adicione produtos ao carrinho primeiro!');
                    return;
                }
                
                // Adicionar itens ao campo hidden
                document.getElementById('itens').value = JSON.stringify(carrinho);
                
                // Enviar formulário
                document.getElementById('formPedido').submit();
            });
        });
        
        function carregarResumo() {
            const resumoItens = document.getElementById('resumo-itens');
            const carrinhoVazio = document.getElementById('carrinho-vazio');
            const resumoTotal = document.getElementById('resumo-total');
            const totalPedido = document.getElementById('total-pedido');
            
            if (carrinho.length === 0) {
                carrinhoVazio.style.display = 'block';
                resumoTotal.style.display = 'none';
                return;
            }
            
            carrinhoVazio.style.display = 'none';
            resumoTotal.style.display = 'block';
            
            // Gerar HTML dos itens
            let html = '<div class="list-group list-group-flush">';
            let total = 0;
            
            carrinho.forEach(item => {
                const subtotal = item.preco * item.quantidade;
                total += subtotal;
                
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${item.nome}</h6>
                            <small class="text-muted">R$ ${item.preco.toFixed(2).replace('.', ',')} × ${item.quantidade}</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">
                            R$ ${subtotal.toFixed(2).replace('.', ',')}
                        </span>
                    </div>
                `;
            });
            
            html += '</div>';
            resumoItens.innerHTML = html;
            totalPedido.textContent = `R$ ${total.toFixed(2).replace('.', ',')}`;
        }
        
        // Sincronizar carrinho com localStorage (caso seja alterado em outra aba)
        window.addEventListener('storage', function(e) {
            if (e.key === 'carrinho') {
                carrinho = JSON.parse(e.newValue) || [];
                carregarResumo();
            }
        });
    </script>
</body>
</html>