<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">
            <i class="bi bi-graph-up"></i> Dashboard de Pedidos
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="/admin/pedidos" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-list"></i> Ver Todos os Pedidos
                </a>
            </div>
        </div>
    </div>

    <!-- Estatísticas do Dia -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-day text-primary" style="font-size: 2rem;"></i>
                    <h5 class="card-title text-primary mt-2">Pedidos Hoje</h5>
                    <h3 class="text-primary"><?= $pedidos_hoje ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <i class="bi bi-currency-dollar text-success" style="font-size: 2rem;"></i>
                    <h5 class="card-title text-success mt-2">Faturamento Hoje</h5>
                    <h3 class="text-success">R$ <?= number_format($total_hoje, 2, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                    <h5 class="card-title text-warning mt-2">Pedidos Pendentes</h5>
                    <h3 class="text-warning"><?= count($pedidos_pendentes) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <i class="bi bi-clock text-info" style="font-size: 2rem;"></i>
                    <h5 class="card-title text-info mt-2">Ticket Médio</h5>
                    <h3 class="text-info">
                        R$ <?= $pedidos_hoje > 0 ? number_format($total_hoje / $pedidos_hoje, 2, ',', '.') : '0,00' ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Status dos Pedidos -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-pie-chart"></i> Status dos Pedidos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($status_opcoes as $status => $nome): ?>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                <div class="text-center">
                                    <?php
                                    $badgeClass = match($status) {
                                        'pendente' => 'bg-warning text-dark',
                                        'confirmado' => 'bg-info',
                                        'preparando' => 'bg-primary',
                                        'saiu_entrega' => 'bg-secondary',
                                        'entregue' => 'bg-success',
                                        'cancelado' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <div class="badge <?= $badgeClass ?> p-3 mb-2" style="font-size: 1.2rem;">
                                        <?= $contadores[$status] ?? 0 ?>
                                    </div>
                                    <br>
                                    <small class="text-muted"><?= $nome ?></small>
                                    <br>
                                    <a href="/admin/pedidos?status=<?= $status ?>" class="btn btn-sm btn-outline-secondary mt-1">
                                        Ver Lista
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pedidos Pendentes -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Pedidos Pendentes
                        <span class="badge bg-dark ms-2"><?= count($pedidos_pendentes) ?></span>
                    </h5>
                </div>
                <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                    <?php if (empty($pedidos_pendentes)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                            <h5 class="text-success mt-3">Nenhum pedido pendente!</h5>
                            <p class="text-muted">Todos os pedidos foram processados.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($pedidos_pendentes as $pedido): ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">
                                            <strong>#<?= $pedido['id'] ?></strong> - 
                                            <?= esc($pedido['cliente_nome']) ?>
                                        </h6>
                                        <small><?= date('H:i', strtotime($pedido['created_at'])) ?></small>
                                    </div>
                                    <p class="mb-1 text-success fw-bold">
                                        R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                                    </p>
                                    <small><?= esc($pedido['cliente_telefone']) ?></small>
                                    <div class="mt-2">
                                        <a href="/admin/pedidos/detalhes/<?= $pedido['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                        <form action="/admin/pedidos/alterar-status/<?= $pedido['id'] ?>" 
                                              method="post" 
                                              class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="confirmado">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check"></i> Confirmar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (count($pedidos_pendentes) > 5): ?>
                    <div class="card-footer text-center">
                        <a href="/admin/pedidos?status=pendente" class="btn btn-sm btn-warning">
                            Ver Todos os Pendentes
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pedidos Recentes -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Pedidos Recentes
                    </h5>
                </div>
                <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                    <?php if (empty($pedidos_recentes)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <h5 class="text-muted mt-3">Nenhum pedido ainda</h5>
                            <p class="text-muted">Os pedidos aparecerão aqui quando forem realizados.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($pedidos_recentes as $pedido): ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <strong>#<?= $pedido['id'] ?></strong> - 
                                                <?= esc($pedido['cliente_nome']) ?>
                                            </h6>
                                            <p class="mb-1">
                                                <strong class="text-success">
                                                    R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                                                </strong>
                                            </p>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <?php
                                            $badgeClass = match($pedido['status']) {
                                                'pendente' => 'bg-warning text-dark',
                                                'confirmado' => 'bg-info',
                                                'preparando' => 'bg-primary',
                                                'saiu_entrega' => 'bg-secondary',
                                                'entregue' => 'bg-success',
                                                'cancelado' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $badgeClass ?> mb-2">
                                                <?= $status_opcoes[$pedido['status']] ?? $pedido['status'] ?>
                                            </span>
                                            <br>
                                            <a href="/admin/pedidos/detalhes/<?= $pedido['id'] ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer text-center">
                    <a href="/admin/pedidos" class="btn btn-sm btn-primary">
                        Ver Todos os Pedidos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh da página a cada 30 segundos
setTimeout(function() {
    location.reload();
}, 30000);

// Notificação de novos pedidos (simulação)
function verificarNovosPedidos() {
    // Em uma implementação real, seria uma chamada AJAX
    const pendentesAtual = <?= count($pedidos_pendentes) ?>;
    
    // Aqui você poderia fazer uma verificação periódica
    // e mostrar notificações para novos pedidos
}

// Confirmar ações críticas
document.addEventListener('DOMContentLoaded', function() {
    const formsConfirmar = document.querySelectorAll('form[action*="alterar-status"]');
    
    formsConfirmar.forEach(form => {
        const statusInput = form.querySelector('input[name="status"]');
        if (statusInput && statusInput.value === 'confirmado') {
            form.addEventListener('submit', function(e) {
                if (!confirm('Confirmar este pedido?')) {
                    e.preventDefault();
                }
            });
        }
    });
});
</script>

<?= $this->endSection() ?>