<?php

namespace App\Controllers;

use App\Models\CategoriaModel;

class AdminCategorias extends BaseController
{
    protected $categoriaModel;
    protected $session;

    public function __construct()
    {
        $this->categoriaModel = new CategoriaModel();
        $this->session = \Config\Services::session();
    }

    // Verificar se está logado
    private function isLoggedIn()
    {
        return $this->session->get('admin_logged_in') === true;
    }

    // Middleware para proteger rotas
    public function _remap($method, ...$params)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin')->with('error', 'Você precisa fazer login para acessar esta área.');
        }

        if (method_exists($this, $method)) {
            return $this->{$method}(...$params);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    // Listar categorias
    public function index()
    {
        $data = [
            'title' => 'Categorias - Admin',
            'pageTitle' => 'Gerenciar Categorias',
            'categorias' => $this->categoriaModel->orderBy('nome', 'ASC')->findAll(),
            'headerActions' => '<a href="/admin/categorias/nova" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nova Categoria
            </a>'
        ];

        return view('admin/categorias/index', $data);
    }

    // Exibir formulário de criação
    public function nova()
    {
        $data = [
            'title' => 'Nova Categoria - Admin',
            'pageTitle' => 'Nova Categoria',
            'headerActions' => '<a href="/admin/categorias" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>'
        ];

        return view('admin/categorias/form', $data);
    }

    // Salvar nova categoria
    public function salvar()
    {
        // Validações
        $rules = [
            'nome' => 'required|min_length[3]|max_length[100]|is_unique[categorias.nome]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Por favor, corrija os erros no formulário.');
        }

        $dados = [
            'nome' => $this->request->getPost('nome'),
            'ativo' => $this->request->getPost('ativo') ? 1 : 0
        ];

        if ($this->categoriaModel->insert($dados)) {
            return redirect()->to('/admin/categorias')->with('success', 'Categoria criada com sucesso!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erro ao criar categoria. Tente novamente.');
        }
    }

    // Exibir formulário de edição
    public function editar($id)
    {
        $categoria = $this->categoriaModel->find($id);

        if (!$categoria) {
            return redirect()->to('/admin/categorias')->with('error', 'Categoria não encontrada.');
        }

        $data = [
            'title' => 'Editar Categoria - Admin',
            'pageTitle' => 'Editar Categoria',
            'categoria' => $categoria,
            'headerActions' => '<a href="/admin/categorias" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>'
        ];

        return view('admin/categorias/form', $data);
    }

    // Atualizar categoria
    public function atualizar($id)
    {
        $categoria = $this->categoriaModel->find($id);

        if (!$categoria) {
            return redirect()->to('/admin/categorias')->with('error', 'Categoria não encontrada.');
        }

        // Validações (nome único, exceto para a própria categoria)
        $rules = [
            'nome' => "required|min_length[3]|max_length[100]|is_unique[categorias.nome,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Por favor, corrija os erros no formulário.');
        }

        $dados = [
            'nome' => $this->request->getPost('nome'),
            'ativo' => $this->request->getPost('ativo') ? 1 : 0
        ];

        if ($this->categoriaModel->update($id, $dados)) {
            return redirect()->to('/admin/categorias')->with('success', 'Categoria atualizada com sucesso!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erro ao atualizar categoria. Tente novamente.');
        }
    }

    // Excluir categoria
    public function excluir($id)
    {
        $categoria = $this->categoriaModel->find($id);

        if (!$categoria) {
            return redirect()->to('/admin/categorias')->with('error', 'Categoria não encontrada.');
        }

        // Verificar se tem produtos vinculados
        $produtoModel = new \App\Models\ProdutoModel();
        $produtosVinculados = $produtoModel->where('categoria_id', $id)->countAllResults();

        if ($produtosVinculados > 0) {
            return redirect()->to('/admin/categorias')->with('error', 
                "Não é possível excluir a categoria '{$categoria['nome']}' pois ela possui {$produtosVinculados} produto(s) vinculado(s).");
        }

        if ($this->categoriaModel->delete($id)) {
            return redirect()->to('/admin/categorias')->with('success', 'Categoria excluída com sucesso!');
        } else {
            return redirect()->to('/admin/categorias')->with('error', 'Erro ao excluir categoria. Tente novamente.');
        }
    }

    // Toggle ativo/inativo via AJAX
    public function toggleStatus($id)
    {
        $categoria = $this->categoriaModel->find($id);

        if (!$categoria) {
            return $this->response->setJSON(['success' => false, 'message' => 'Categoria não encontrada']);
        }

        $novoStatus = $categoria['ativo'] == 1 ? 0 : 1;

        if ($this->categoriaModel->update($id, ['ativo' => $novoStatus])) {
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'Status atualizado com sucesso',
                'novoStatus' => $novoStatus
            ]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Erro ao atualizar status']);
        }
    }
}