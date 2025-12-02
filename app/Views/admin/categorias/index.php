<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-tags"></i> Lista de Categorias
                    </h5>
                    <span class="badge bg-primary"><?= count($categorias) ?> categoria(s)</span>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($categorias)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-tags text-muted" style="font-size: 4rem;"></i>
                        <h4 class="text-muted mt-3">Nenhuma categoria encontrada</h4>
                        <p class="text-muted">Crie sua primeira categoria para organizar os produtos.</p>
                        <a href="/admin/categorias/criar" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Criar Primeira Categoria
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="60">#</th>
                                    <th>Nome da Categoria</th>
                                    <th width="100" class="text-center">Status</th>
                                    <th width="120" class="text-center">Produtos</th>
                                    <th width="150" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categorias as $categoria): ?>
                                    <tr>
                                        <td class="text-muted">#<?= $categoria['id'] ?></td>
                                        <td>
                                            <strong><?= esc($categoria['nome']) ?></strong>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm <?= $categoria['ativo'] ? 'btn-success' : 'btn-secondary' ?>" 
                                                    onclick="toggleStatus(<?= $categoria['id'] ?>)" 
                                                    id="status-<?= $categoria['id'] ?>">
                                                <i class="bi bi-<?= $categoria['ativo'] ? 'check-circle' : 'x-circle' ?>"></i>
                                                <?= $categoria['ativo'] ? 'Ativo' : 'Inativo' ?>
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            <?php 
                                            // Contar produtos da categoria
                                            $produtoModel = new \App\Models\ProdutoModel();
                                            $totalProdutos = $produtoModel->where('categoria_id', $categoria['id'])->countAllResults();
                                            ?>
                                            <span class="badge bg-<?= $totalProdutos > 0 ? 'primary' : 'secondary' ?>">
                                                <?= $totalProdutos ?> produto(s)
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="/admin/categorias/editar/<?= $categoria['id'] ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="confirmarExclusao(<?= $categoria['id'] ?>, '<?= esc($categoria['nome']) ?>')"
                                                        title="Excluir"
                                                        <?= $totalProdutos > 0 ? 'disabled' : '' ?>>
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmação de Exclusão -->
<div class="modal fade" id="modalExclusao" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle text-warning"></i> Confirmar Exclusão
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir a categoria <strong id="nomeCategoria"></strong>?</p>
                <p class="text-muted mb-0">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarExclusao" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Sim, Excluir
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleStatus(id) {
        const btn = document.getElementById('status-' + id);
        const originalHTML = btn.innerHTML;
        
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Alterando...';
        
        fetch(`/admin/categorias/toggle-status/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.novoStatus == 1) {
                    btn.className = 'btn btn-sm btn-success';
                    btn.innerHTML = '<i class="bi bi-check-circle"></i> Ativo';
                } else {
                    btn.className = 'btn btn-sm btn-secondary';
                    btn.innerHTML = '<i class="bi bi-x-circle"></i> Inativo';
                }
                
                // Mostrar mensagem de sucesso
                showAlert('success', data.message);
            } else {
                btn.innerHTML = originalHTML;
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            btn.innerHTML = originalHTML;
            showAlert('error', 'Erro ao alterar status. Tente novamente.');
        })
        .finally(() => {
            btn.disabled = false;
        });
    }
    
    function confirmarExclusao(id, nome) {
        document.getElementById('nomeCategoria').textContent = nome;
        document.getElementById('btnConfirmarExclusao').href = `/admin/categorias/excluir/${id}`;
        new bootstrap.Modal(document.getElementById('modalExclusao')).show();
    }
    
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const container = document.querySelector('.content-area');
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto-remover após 5 segundos
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
</script>
<?= $this->endSection() ?>