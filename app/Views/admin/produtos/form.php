<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-<?= isset($produto) ? 'pencil' : 'plus-circle' ?>"></i> 
                    <?= isset($produto) ? 'Editar Produto' : 'Novo Produto' ?>
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= isset($produto) ? "/admin/produtos/atualizar/{$produto['id']}" : '/admin/produtos/salvar' ?>" 
                      method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Nome do Produto -->
                            <div class="mb-3">
                                <label for="nome" class="form-label">
                                    <i class="bi bi-tag"></i> Nome do Produto *
                                </label>
                                <input type="text" 
                                       class="form-control <?= session('errors.nome') ? 'is-invalid' : '' ?>" 
                                       id="nome" 
                                       name="nome" 
                                       value="<?= old('nome', $produto['nome'] ?? '') ?>"
                                       placeholder="Ex: Hambúrguer Clássico, Coca-Cola 350ml..."
                                       maxlength="100">
                                       required>
                                
                                <?php if (session('errors.nome')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.nome') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Categoria -->
                            <div class="mb-3">
                                <label for="categoria_id" class="form-label">
                                    <i class="bi bi-collection"></i> Categoria *
                                </label>
                                <select class="form-select <?= session('errors.categoria_id') ? 'is-invalid' : '' ?>" 
                                        id="categoria_id" 
                                        name="categoria_id" 
                                        required>
                                    <option value="">Selecione uma categoria</option>
                                    <?php foreach ($categorias as $categoria): ?>
                                        <option value="<?= $categoria['id'] ?>"
                                                <?= old('categoria_id', $produto['categoria_id'] ?? '') == $categoria['id'] ? 'selected' : '' ?>>
                                            <?= esc($categoria['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                
                                <?php if (session('errors.categoria_id')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.categoria_id') ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> 
                                    <a href="/admin/categorias/nova" target="_blank">Criar nova categoria</a>
                                </div>
                            </div>

                            <!-- Preço -->
                            <div class="mb-3">
                                <label for="preco" class="form-label">
                                    <i class="bi bi-currency-dollar"></i> Preço *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="text" 
                                           class="form-control <?= session('errors.preco') ? 'is-invalid' : '' ?>" 
                                           id="preco" 
                                           name="preco" 
                                           value="<?= old('preco', isset($produto) ? number_format($produto['preco'], 2, ',', '.') : '') ?>"
                                           placeholder="0,00"
                                           required>
                                    
                                    <?php if (session('errors.preco')): ?>
                                        <div class="invalid-feedback">
                                            <?= session('errors.preco') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> 
                                    Use vírgula para separar os centavos (ex: 15,90)
                                </div>
                            </div>

                            <!-- Status Disponível -->
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-toggle-on"></i> Disponibilidade
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="disponivel" 
                                           name="disponivel" 
                                           value="1"
                                           <?= old('disponivel', $produto['disponivel'] ?? 1) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="disponivel">
                                        <span id="statusText">
                                            <?= old('disponivel', $produto['disponivel'] ?? 1) ? 'Produto Disponível' : 'Produto Indisponível' ?>
                                        </span>
                                    </label>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> 
                                    Apenas produtos disponíveis aparecem no site.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="d-flex justify-content-between">
                        <a href="/admin/produtos" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-<?= isset($produto) ? 'check-circle' : 'plus-circle' ?>"></i> 
                            <?= isset($produto) ? 'Atualizar Produto' : 'Criar Produto' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card de Dicas -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="bi bi-lightbulb text-warning"></i> Dicas para um bom produto
                </h6>
                <ul class="mb-0 small text-muted">
                    <li>Use nomes claros e atrativos</li>
                    <li>Defina preços competitivos</li>
                    <li>Escolha a categoria correta</li>
                    <li>Marque como disponível para aparecer no site</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus no campo nome
    document.getElementById('nome').focus();
    
    // Atualizar texto do status dinamicamente
    document.getElementById('disponivel').addEventListener('change', function() {
        const statusText = document.getElementById('statusText');
        if (this.checked) {
            statusText.textContent = 'Produto Disponível';
        } else {
            statusText.textContent = 'Produto Indisponível';
        }
    });
    
    // Formatação do preço (mais simples)
    const precoInput = document.getElementById('preco');
    precoInput.addEventListener('input', function() {
        // Permitir apenas números e vírgula
        this.value = this.value.replace(/[^0-9,]/g, '');
        
        // Garantir apenas uma vírgula
        const parts = this.value.split(',');
        if (parts.length > 2) {
            this.value = parts[0] + ',' + parts.slice(1).join('');
        }
        
        // Limitar casas decimais a 2
        if (parts[1] && parts[1].length > 2) {
            this.value = parts[0] + ',' + parts[1].substring(0, 2);
        }
    });
    
});

// Validação em tempo real do nome
document.getElementById('nome').addEventListener('input', function() {
    const valor = this.value.trim();
    
    if (valor.length < 3) {
        this.classList.add('is-invalid');
    } else {
        this.classList.remove('is-invalid');
    }
});
</script>
<?= $this->endSection() ?>