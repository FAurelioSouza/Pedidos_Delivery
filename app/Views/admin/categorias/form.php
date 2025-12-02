<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-<?= isset($categoria) ? 'pencil' : 'plus-circle' ?>"></i> 
                    <?= isset($categoria) ? 'Editar Categoria' : 'Nova Categoria' ?>
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= isset($categoria) ? "/admin/categorias/atualizar/{$categoria['id']}" : '/admin/categorias/salvar' ?>" 
                      method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="nome" class="form-label">
                            <i class="bi bi-tag"></i> Nome da Categoria *
                        </label>
                        <input type="text" 
                               class="form-control <?= session('errors.nome') ? 'is-invalid' : '' ?>" 
                               id="nome" 
                               name="nome" 
                               value="<?= old('nome', $categoria['nome'] ?? '') ?>"
                               placeholder="Ex: Lanches, Bebidas, Sobremesas..."
                               maxlength="100"
                               required>
                        
                        <?php if (session('errors.nome')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.nome') ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> 
                            O nome deve ser único e ter entre 3 e 100 caracteres.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-toggle-on"></i> Status
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="ativo" 
                                   name="ativo" 
                                   value="1"
                                   <?= old('ativo', $categoria['ativo'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="ativo">
                                <span id="statusText">
                                    <?= old('ativo', $categoria['ativo'] ?? 1) ? 'Categoria Ativa' : 'Categoria Inativa' ?>
                                </span>
                            </label>
                        </div>
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> 
                            Apenas categorias ativas aparecerão no site público.
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/admin/categorias" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-<?= isset($categoria) ? 'check-circle' : 'plus-circle' ?>"></i> 
                            <?= isset($categoria) ? 'Atualizar Categoria' : 'Criar Categoria' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card de Ajuda -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="bi bi-lightbulb text-warning"></i> Dicas
                </h6>
                <ul class="mb-0 small text-muted">
                    <li>Use nomes claros e descritivos para as categorias</li>
                    <li>Categorias inativas não aparecem no site público</li>
                    <li>Você pode reativar uma categoria a qualquer momento</li>
                    <li>Não é possível excluir categorias que tenham produtos vinculados</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Atualizar texto do status dinamicamente
    document.getElementById('ativo').addEventListener('change', function() {
        const statusText = document.getElementById('statusText');
        if (this.checked) {
            statusText.textContent = 'Categoria Ativa';
        } else {
            statusText.textContent = 'Categoria Inativa';
        }
    });

    // Auto-focus no campo nome
    document.getElementById('nome').focus();

    // Validação em tempo real
    document.getElementById('nome').addEventListener('input', function() {
        const valor = this.value.trim();
        const feedback = this.nextElementSibling;
        
        if (valor.length < 3) {
            this.classList.add('is-invalid');
            if (feedback && feedback.classList.contains('invalid-feedback')) {
                feedback.textContent = 'O nome deve ter pelo menos 3 caracteres.';
            }
        } else {
            this.classList.remove('is-invalid');
        }
    });
</script>
<?= $this->endSection() ?>