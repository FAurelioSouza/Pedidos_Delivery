<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Pedido Realizado' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <!-- Header -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-shop"></i> Delivery Express
            </a>
            <span class="navbar-text">
                <i class="bi bi-check-circle"></i> Pedido Confirmado
            </span>
        </div>
    </nav>

    <!-- Container Principal -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Card de Sucesso -->
                <div class="card shadow-sm border-success">
                    <div class="card-header bg-success text-white text-center">
                        <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                        <h3 class="mt-2 mb-0">Pedido Realizado com Sucesso!</h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="alert alert-success">
                            <h5>Número do Pedido: <strong>#<?= $pedido['id'] ?></strong></h5>
                            <p class="mb-0">Guarde este número para acompanhamento</p>
                        </div>
                        
                        <div class="row text-start">
                            <div class="col-md-6">
                                <h6><i class="bi bi-person"></i> Cliente:</h6>
                                <p><?= esc($pedido['cliente_nome']) ?></p>
                                
                                <h6><i class="bi bi-telephone"></i> Telefone:</h6>
                                <p><?= esc($pedido['cliente_telefone']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="bi bi-geo-alt"></i> Endereço:</h6>
                                <p><?= nl2br(esc($pedido['endereco'])) ?></p>
                                
                                <h6><i class="bi bi-clock"></i> Data/Hora:</h6>
                                <p><?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Itens do Pedido -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-list-ul"></i> Itens do Pedido
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php foreach ($itens as $item): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= esc($item['nome']) ?></h6>
                                        <small class="text-muted">
                                            R$ <?= number_format($item['preco'], 2, ',', '.') ?> × <?= $item['quantidade'] ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">
                                        R$ <?= number_format($item['subtotal'], 2, ',', '.') ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Total:</h5>
                            <h4 class="text-success fw-bold mb-0">
                                R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                            </h4>
                        </div>
                    </div>
                </div>

                <!-- Status e Informações -->
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="bi bi-info-circle text-info"></i> Status do Pedido:</h6>
                                <span class="badge bg-warning fs-6">
                                    <?= ucfirst($pedido['status']) ?>
                                </span>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="bi bi-clock-history text-info"></i> Tempo estimado:</h6>
                                <p class="mb-0">30-45 minutos</p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-telephone"></i>
                            <strong>Acompanhe seu pedido:</strong><br>
                            Em breve entraremos em contato pelo telefone informado para confirmar o pedido e informar o tempo de entrega.
                        </div>
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="text-center mt-4">
                    <a href="/" class="btn btn-primary btn-lg">
                        <i class="bi bi-house"></i> Voltar ao Início
                    </a>
                    <button class="btn btn-outline-secondary btn-lg ms-2" onclick="window.print()">
                        <i class="bi bi-printer"></i> Imprimir Comprovante
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Limpar carrinho após pedido -->
    <script>
        // Limpar carrinho do localStorage após pedido realizado
        localStorage.removeItem('carrinho');
        
        // Auto-refresh da página a cada 30 segundos (para atualizações de status futuras)
        setTimeout(function() {
            // location.reload(); // Descomentado se quiser auto-refresh
        }, 30000);
    </script>
</body>
</html>