<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">
            <i class="bi bi-receipt"></i> Pedido #<?= $pedido['id'] ?>
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="/admin/pedidos" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Voltar à Lista
                </a>
                <a href="/admin/pedidos/imprimir/<?= $pedido['id'] ?>" 
                   class="btn btn-sm btn-outline-primary" 
                   target="_blank">
                    <i class="bi bi-printer"></i> Imprimir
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

    <div class="row">
        <!-- Informações do Pedido -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informações do Pedido
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-person"></i> Cliente:</h6>
                            <p class="fw-bold"><?= esc($pedido['cliente_nome']) ?></p>
                            
                            <h6><i class="bi bi-telephone"></i> Telefone:</h6>
                            <p>
                                <a href="tel:<?= esc($pedido['cliente_telefone']) ?>" class="text-decoration-none">
                                    <?= esc($pedido['cliente_telefone']) ?>
                                </a>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-calendar"></i> Data/Hora:</h6>
                            <p><?= date('d/m/Y H:i:s', strtotime($pedido['created_at'])) ?></p>
                            
                            <h6><i class="bi bi-currency-dollar"></i> Total:</h6>
                            <p class="fw-bold text-success fs-5">
                                R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                            </p>
                        </div>
                    </div>
                    
                    <h6><i class="bi bi-geo-alt"></i> Endereço de Entrega:</h6>
                    <p class="border p-3 rounded bg-light">
                        <?= nl2br(esc($pedido['endereco'])) ?>
                    </p>
                </div>
            </div>

            <!-- Itens do Pedido -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-basket"></i> Itens do Pedido
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th width="100">Preço Unit.</th>
                                    <th width="80">Qtd.</th>
                                    <th width="120">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $totalItens = 0; ?>
                                <?php foreach ($pedido['itens_array'] as $item): ?>
                                    <?php $totalItens += $item['quantidade']; ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($item['nome']) ?></strong>
                                        </td>
                                        <td>
                                            R$ <?= number_format($item['preco'], 2, ',', '.') ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary"><?= $item['quantidade'] ?></span>
                                        </td>
                                        <td class="fw-bold">
                                            R$ <?= number_format($item['subtotal'], 2, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2">Total</th>
                                    <th class="text-center">
                                        <span class="badge bg-primary"><?= $totalItens ?> itens</span>
                                    </th>
                                    <th class="text-success">
                                        R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações e Status -->
        <div class="col-lg-4">
            <!-- Status Atual -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-flag"></i> Status do Pedido
                    </h5>
                </div>
                <div class="card-body text-center">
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
                    <span class="badge <?= $badgeClass ?> fs-4 p-3">
                        <?= $status_opcoes[$pedido['status']] ?? $pedido['status'] ?>
                    </span>
                </div>
            </div>

            <!-- Alterar Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-arrow-clockwise"></i> Alterar Status
                    </h5>
                </div>
                <div class="card-body">
                    <form action="/admin/pedidos/alterar-status/<?= $pedido['id'] ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <select class="form-select" name="status" required>
                                <option value="">Selecione o novo status...</option>
                                <?php foreach ($status_opcoes as $valor => $nome): ?>
                                    <?php if ($valor !== $pedido['status']): ?>
                                        <option value="<?= $valor ?>"><?= $nome ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Alterar Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning"></i> Ações Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <!-- Ligar para cliente -->
                        <a href="tel:<?= esc($pedido['cliente_telefone']) ?>" class="btn btn-outline-success">
                            <i class="bi bi-telephone-fill"></i> Ligar para Cliente
                        </a>
                        
                        <!-- WhatsApp -->
                        <?php 
                        $telefoneWhats = preg_replace('/\D/', '', $pedido['cliente_telefone']);
                        $mensagem = urlencode("Olá {$pedido['cliente_nome']}! Seu pedido #{$pedido['id']} está sendo processado. Total: R$ " . number_format($pedido['total'], 2, ',', '.'));
                        ?>
                        <a href="https://wa.me/55<?= $telefoneWhats ?>?text=<?= $mensagem ?>" 
                           class="btn btn-outline-success" 
                           target="_blank">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                        
                        <!-- Status específicos -->
                        <?php if ($pedido['status'] === 'pendente'): ?>
                            <form action="/admin/pedidos/alterar-status/<?= $pedido['id'] ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="confirmado">
                                <button type="submit" class="btn btn-info w-100">
                                    <i class="bi bi-check-circle"></i> Confirmar Pedido
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($pedido['status'] === 'confirmado'): ?>
                            <form action="/admin/pedidos/alterar-status/<?= $pedido['id'] ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="preparando">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-clock"></i> Iniciar Preparo
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($pedido['status'] === 'preparando'): ?>
                            <form action="/admin/pedidos/alterar-status/<?= $pedido['id'] ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="saiu_entrega">
                                <button type="submit" class="btn btn-secondary w-100">
                                    <i class="bi bi-truck"></i> Saiu p/ Entrega
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($pedido['status'] === 'saiu_entrega'): ?>
                            <form action="/admin/pedidos/alterar-status/<?= $pedido['id'] ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="entregue">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check2-circle"></i> Marcar como Entregue
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Confirmar mudanças de status críticas
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form[action*="alterar-status"]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const statusInput = form.querySelector('input[name="status"]');
            const selectStatus = form.querySelector('select[name="status"]');
            
            let status = statusInput ? statusInput.value : selectStatus.value;
            
            if (status === 'cancelado') {
                if (!confirm('Tem certeza que deseja CANCELAR este pedido?')) {
                    e.preventDefault();
                }
            } else if (status === 'entregue') {
                if (!confirm('Confirmar que o pedido foi ENTREGUE?')) {
                    e.preventDefault();
                }
            }
        });
    });
});
</script>

<?= $this->endSection() ?>