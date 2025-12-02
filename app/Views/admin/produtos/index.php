<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <!-- Filtros -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="categoria" class="form-label">
                            <i class="bi bi-funnel"></i> Filtrar por Categoria
                        </label>
                        <select class="form-select" id="categoria" name="categoria" onchange="this.form.submit()">
                            <option value="">Todas as categorias</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>" 
                                        <?= $categoriaFiltro == $categoria['id'] ? 'selected' : '' ?>>
                                    <?= esc($categoria['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <?php if ($categoriaFiltro): ?>
                            <a href="/admin/produtos" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Limpar
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de Produtos -->
        <div class="card">
            <div class="card-body">
                <?php if (empty($produtos)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-box-seam text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Nenhum produto encontrado</h5>
                        <p class="text-muted">
                            <?php if ($categoriaFiltro): ?>
                                Não há produtos na categoria selecionada.
                            <?php else: ?>
                                Comece criando seu primeiro produto.
                            <?php endif; ?>
                        </p>
                        <a href="/admin/produtos/novo" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Criar Primeiro Produto
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="80">ID</th>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th width="100">Preço</th>
                                    <th width="80" class="text-center">Disponível</th>
                                    <th width="120" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produtos as $produto): ?>
                                    <tr>
                                        <td class="text-center">
                                            <strong class="text-primary">#<?= $produto['id'] ?></strong>
                                        </td>
                                        <td>
                                            <strong><?= esc($produto['nome']) ?></strong>
                                        </td>
                                        <td>
                                            <?php if ($produto['categoria_nome']): ?>
                                                <span class="badge bg-secondary">
                                                    <?= esc($produto['categoria_nome']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Sem categoria</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                            </strong>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" 
                                                    class="btn btn-sm toggle-status <?= $produto['disponivel'] ? 'btn-success' : 'btn-secondary' ?>"
                                                    data-id="<?= $produto['id'] ?>"
                                                    data-status="<?= $produto['disponivel'] ?>">
                                                <i class="bi bi-<?= $produto['disponivel'] ? 'toggle-on' : 'toggle-off' ?>"></i>
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="/admin/produtos/editar/<?= $produto['id'] ?>" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="confirmarExclusao(<?= $produto['id'] ?>, '<?= esc($produto['nome']) ?>')"
                                                        title="Excluir">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <p class="text-muted small">
                            <i class="bi bi-info-circle"></i>
                            Total: <?= count($produtos) ?> produto(s) 
                            <?= $categoriaFiltro ? 'na categoria selecionada' : 'cadastrado(s)' ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Toggle status via AJAX
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-status').forEach(function(button) {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const statusAtual = parseInt(this.dataset.status);
            
            fetch(`/admin/produtos/toggle/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Atualizar visual do botão
                    this.dataset.status = data.status;
                    
                    if (data.status == 1) {
                        this.className = 'btn btn-sm toggle-status btn-success';
                        this.innerHTML = '<i class="bi bi-toggle-on"></i>';
                    } else {
                        this.className = 'btn btn-sm toggle-status btn-secondary';
                        this.innerHTML = '<i class="bi bi-toggle-off"></i>';
                    }
                    
                    // Mostrar toast de sucesso
                    showToast('success', data.message);
                } else {
                    showToast('error', data.message);
                }
            })
            .catch(error => {
                showToast('error', 'Erro ao atualizar status do produto.');
                console.error('Erro:', error);
            });
        });
    });
});

// Confirmar exclusão
function confirmarExclusao(id, nome) {
    if (confirm(`Tem certeza que deseja excluir o produto "${nome}"?\n\nEsta ação não pode ser desfeita.`)) {
        window.location.href = `/admin/produtos/excluir/${id}`;
    }
}

// Função para mostrar toasts
function showToast(type, message) {
    const toastContainer = document.querySelector('.toast-container');
    if (toastContainer) {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'}`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        toastContainer.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remover após 5 segundos
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 5000);
    }
}
</script>
<?= $this->endSection() ?>