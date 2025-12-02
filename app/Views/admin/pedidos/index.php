<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">
            <i class="bi bi-receipt-cutoff"></i> Gerenciar Pedidos
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="/admin/pedidos/dashboard" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-graph-up"></i> Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Alertas -->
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

    <!-- Cards de Estatísticas -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h5 class="card-title text-warning">Pendentes</h5>
                    <h3 class="text-warning"><?= $contadores['pendente'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h5 class="card-title text-info">Confirmados</h5>
                    <h3 class="text-info"><?= $contadores['confirmado'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">Preparando</h5>
                    <h3 class="text-primary"><?= $contadores['preparando'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card border-secondary">
                <div class="card-body text-center">
                    <h5 class="card-title text-secondary">Saiu Entrega</h5>
                    <h3 class="text-secondary"><?= $contadores['saiu_entrega'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">Entregues</h5>
                    <h3 class="text-success"><?= $contadores['entregue'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <h5 class="card-title text-danger">Cancelados</h5>
                    <h3 class="text-danger"><?= $contadores['cancelado'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Filtrar por Status:</label>
                    <select class="form-select" name="status" id="status">
                        <option value="todos" <?= ($status_atual === 'todos' || !$status_atual) ? 'selected' : '' ?>>
                            Todos os Status
                        </option>
                        <?php foreach ($status_opcoes as $valor => $nome): ?>
                            <option value="<?= $valor ?>" <?= ($status_atual === $valor) ? 'selected' : '' ?>>
                                <?= $nome ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="busca" class="form-label">Buscar Cliente:</label>
                    <input type="text" 
                           class="form-control" 
                           name="busca" 
                           id="busca" 
                           value="<?= esc($busca_atual) ?>"
                           placeholder="Nome ou telefone...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filtrar
                        </button>
                        <a href="/admin/pedidos" class="btn btn-outline-secondary">
                            <i class="bi bi-x"></i> Limpar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabela de Pedidos -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-list"></i> Lista de Pedidos
                <?php if ($status_atual && $status_atual !== 'todos'): ?>
                    - Status: <?= $status_opcoes[$status_atual] ?>
                <?php endif; ?>
            </h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($pedidos)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <h4 class="text-muted mt-3">Nenhum pedido encontrado</h4>
                    <p class="text-muted">
                        <?php if ($busca_atual || ($status_atual && $status_atual !== 'todos')): ?>
                            Tente alterar os filtros de busca.
                        <?php else: ?>
                            Os pedidos aparecerão aqui quando forem realizados.
                        <?php endif; ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="80">ID</th>
                                <th>Cliente</th>
                                <th>Telefone</th>
                                <th>Total</th>
                                <th width="120">Status</th>
                                <th>Data/Hora</th>
                                <th width="160">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td>
                                        <strong>#<?= $pedido['id'] ?></strong>
                                    </td>
                                    <td>
                                        <strong><?= esc($pedido['cliente_nome']) ?></strong>
                                    </td>
                                    <td>
                                        <a href="tel:<?= esc($pedido['cliente_telefone']) ?>" class="text-decoration-none">
                                            <i class="bi bi-telephone"></i> <?= esc($pedido['cliente_telefone']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                                        </strong>
                                    </td>
                                    <td>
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
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= $status_opcoes[$pedido['status']] ?? $pedido['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small>
                                            <?= date('d/m/Y', strtotime($pedido['created_at'])) ?><br>
                                            <?= date('H:i', strtotime($pedido['created_at'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="/admin/pedidos/detalhes/<?= $pedido['id'] ?>" 
                                               class="btn btn-outline-primary"
                                               title="Ver Detalhes">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="/admin/pedidos/imprimir/<?= $pedido['id'] ?>" 
                                               class="btn btn-outline-secondary"
                                               title="Imprimir"
                                               target="_blank">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginação (desabilitada temporariamente) -->
                <?php if ($pager && $pager->getPageCount() > 1): ?>
                    <div class="card-footer">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Auto-refresh da página a cada 30 segundos
setTimeout(function() {
    location.reload();
}, 30000);

// Confirmar antes de alterar status para cancelado
function confirmarCancelamento(pedidoId) {
    if (confirm('Tem certeza que deseja cancelar este pedido?')) {
        document.getElementById('form-status-' + pedidoId).submit();
    }
}
</script>

<?= $this->endSection() ?>