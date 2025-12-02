<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row">
    <!-- Cards de estatísticas -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title text-muted mb-1">Total de Pedidos</h6>
                        <h3 class="mb-0"><?= $total_pedidos ?></h3>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-clipboard-check fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title text-muted mb-1">Categorias</h6>
                        <h3 class="mb-0"><?= $total_categorias ?></h3>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-tags fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title text-muted mb-1">Produtos</h6>
                        <h3 class="mb-0"><?= $total_produtos ?></h3>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-box fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title text-muted mb-1">Pendentes Hoje</h6>
                        <h3 class="mb-0"><?= $pedidos_por_status['pendente'] ?? 0 ?></h3>
                    </div>
                    <div class="text-danger">
                        <i class="bi bi-clock fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Pedidos por Status -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pie-chart"></i> Pedidos por Status
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($pedidos_por_status)): ?>
                    <?php 
                    $status_labels = [
                        'pendente' => ['Pendentes', 'warning'],
                        'confirmado' => ['Confirmados', 'info'],
                        'preparando' => ['Preparando', 'primary'],
                        'saiu_entrega' => ['Saiu p/ Entrega', 'secondary'],
                        'entregue' => ['Entregues', 'success'],
                        'cancelado' => ['Cancelados', 'danger']
                    ];
                    ?>
                    <?php foreach ($status_labels as $status => $config): ?>
                        <?php if (isset($pedidos_por_status[$status])): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span><?= $config[0] ?></span>
                                <span class="badge bg-<?= $config[1] ?>"><?= $pedidos_por_status[$status] ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">Nenhum pedido encontrado.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Pedidos Recentes -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history"></i> Pedidos Recentes
                </h5>
                <a href="/admin/pedidos" class="btn btn-sm btn-outline-primary">Ver Todos</a>
            </div>
            <div class="card-body">
                <?php if (!empty($pedidos_recentes)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($pedidos_recentes as $pedido): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">#<?= str_pad($pedido['id'], 4, '0', STR_PAD_LEFT) ?></h6>
                                        <p class="mb-1"><?= $pedido['cliente_nome'] ?></p>
                                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?></small>
                                    </div>
                                    <div class="text-end">
                                        <strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong>
                                        <br>
                                        <span class="badge bg-<?= $pedido['status'] == 'pendente' ? 'warning' : 
                                            ($pedido['status'] == 'entregue' ? 'success' : 'primary') ?>">
                                            <?= ucfirst($pedido['status']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Nenhum pedido recente.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Ações Rápidas -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning"></i> Ações Rápidas
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="/admin/categorias/criar" class="btn btn-outline-primary w-100">
                            <i class="bi bi-plus-circle"></i> Nova Categoria
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="/admin/produtos/criar" class="btn btn-outline-success w-100">
                            <i class="bi bi-plus-circle"></i> Novo Produto
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="/admin/pedidos" class="btn btn-outline-warning w-100">
                            <i class="bi bi-list-check"></i> Ver Pedidos
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="/" target="_blank" class="btn btn-outline-info w-100">
                            <i class="bi bi-box-arrow-up-right"></i> Ver Site
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>