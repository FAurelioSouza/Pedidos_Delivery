<?php

namespace App\Controllers;

use App\Models\ProdutoModel;
use App\Models\CategoriaModel;

class AdminProdutos extends BaseController
{
    protected $produtoModel;
    protected $categoriaModel;
    protected $session;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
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

    // Listar produtos
    public function index()
    {
        $categoriaFiltro = $this->request->getGet('categoria');
        
        // Buscar produtos com categoria
        $query = $this->produtoModel
            ->select('produtos.*, categorias.nome as categoria_nome')
            ->join('categorias', 'categorias.id = produtos.categoria_id', 'left')
            ->orderBy('produtos.nome', 'ASC');
        
        // Filtrar por categoria se especificado
        if ($categoriaFiltro) {
            $query->where('produtos.categoria_id', $categoriaFiltro);
        }
        
        $produtos = $query->findAll();
        
        // Buscar categorias para o filtro
        $categorias = $this->categoriaModel->where('ativo', 1)->orderBy('nome', 'ASC')->findAll();
        
        $data = [
            'title' => 'Produtos - Admin',
            'pageTitle' => 'Gerenciar Produtos',
            'produtos' => $produtos,
            'categorias' => $categorias,
            'categoriaFiltro' => $categoriaFiltro,
            'headerActions' => '<a href="/admin/produtos/novo" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Novo Produto
            </a>'
        ];

        return view('admin/produtos/index', $data);
    }

    // Exibir formulário de criação
    public function novo()
    {
        $categorias = $this->categoriaModel->where('ativo', 1)->orderBy('nome', 'ASC')->findAll();
        
        if (empty($categorias)) {
            return redirect()->to('/admin/produtos')
                ->with('error', 'Não há categorias ativas. Crie pelo menos uma categoria antes de adicionar produtos.');
        }
        
        $data = [
            'title' => 'Novo Produto - Admin',
            'pageTitle' => 'Novo Produto',
            'categorias' => $categorias,
            'headerActions' => '<a href="/admin/produtos" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>'
        ];

        return view('admin/produtos/form', $data);
    }

    // Salvar novo produto
    public function salvar()
    {
        // Primeiro, converter o preço do formato brasileiro para formato decimal
        $precoInput = $this->request->getPost('preco');
        $precoFormatado = str_replace(',', '.', str_replace('.', '', $precoInput));
        
        $rules = [
            'nome' => [
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[produtos.nome]',
                'errors' => [
                    'required' => 'O nome do produto é obrigatório.',
                    'min_length' => 'O nome deve ter pelo menos 3 caracteres.',
                    'max_length' => 'O nome não pode exceder 100 caracteres.',
                    'is_unique' => 'Já existe um produto com este nome.'
                ]
            ],
            'categoria_id' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required' => 'Selecione uma categoria.',
                    'is_natural_no_zero' => 'Categoria inválida.'
                ]
            ]
        ];
        
        // Validar preço manualmente
        if (empty($precoInput)) {
            return redirect()->back()->withInput()->with('errors', ['preco' => 'O preço é obrigatório.']);
        }
        
        if (!is_numeric($precoFormatado) || $precoFormatado <= 0) {
            return redirect()->back()->withInput()->with('errors', ['preco' => 'Digite um preço válido maior que zero.']);
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dados = [
            'nome' => $this->request->getPost('nome'),
            'categoria_id' => $this->request->getPost('categoria_id'),
            'preco' => (float) $precoFormatado,
            'disponivel' => $this->request->getPost('disponivel') ? 1 : 0
        ];

        if ($this->produtoModel->insert($dados)) {
            return redirect()->to('/admin/produtos')->with('success', 'Produto criado com sucesso!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erro ao salvar produto. Tente novamente.');
        }
    }

    // Exibir formulário de edição
    public function editar($id)
    {
        $produto = $this->produtoModel->find($id);

        if (!$produto) {
            return redirect()->to('/admin/produtos')->with('error', 'Produto não encontrado.');
        }

        $categorias = $this->categoriaModel->where('ativo', 1)->orderBy('nome', 'ASC')->findAll();

        $data = [
            'title' => 'Editar Produto - Admin',
            'pageTitle' => 'Editar Produto',
            'produto' => $produto,
            'categorias' => $categorias,
            'headerActions' => '<a href="/admin/produtos" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>'
        ];

        return view('admin/produtos/form', $data);
    }

    // Atualizar produto
    public function atualizar($id)
    {
        $produto = $this->produtoModel->find($id);

        if (!$produto) {
            return redirect()->to('/admin/produtos')->with('error', 'Produto não encontrado.');
        }

        // Converter o preço do formato brasileiro para formato decimal
        $precoInput = $this->request->getPost('preco');
        $precoFormatado = str_replace(',', '.', str_replace('.', '', $precoInput));

        $rules = [
            'nome' => [
                'rules' => "required|min_length[3]|max_length[100]|is_unique[produtos.nome,id,{$id}]",
                'errors' => [
                    'required' => 'O nome do produto é obrigatório.',
                    'min_length' => 'O nome deve ter pelo menos 3 caracteres.',
                    'max_length' => 'O nome não pode exceder 100 caracteres.',
                    'is_unique' => 'Já existe um produto com este nome.'
                ]
            ],
            'categoria_id' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required' => 'Selecione uma categoria.',
                    'is_natural_no_zero' => 'Categoria inválida.'
                ]
            ]
        ];
        
        // Validar preço manualmente
        if (empty($precoInput)) {
            return redirect()->back()->withInput()->with('errors', ['preco' => 'O preço é obrigatório.']);
        }
        
        if (!is_numeric($precoFormatado) || $precoFormatado <= 0) {
            return redirect()->back()->withInput()->with('errors', ['preco' => 'Digite um preço válido maior que zero.']);
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dados = [
            'nome' => $this->request->getPost('nome'),
            'categoria_id' => $this->request->getPost('categoria_id'),
            'preco' => (float) $precoFormatado,
            'disponivel' => $this->request->getPost('disponivel') ? 1 : 0
        ];

        if ($this->produtoModel->update($id, $dados)) {
            return redirect()->to('/admin/produtos')->with('success', 'Produto atualizado com sucesso!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erro ao atualizar produto. Tente novamente.');
        }
    }

    // Excluir produto
    public function excluir($id)
    {
        $produto = $this->produtoModel->find($id);

        if (!$produto) {
            return redirect()->to('/admin/produtos')->with('error', 'Produto não encontrado.');
        }



        if ($this->produtoModel->delete($id)) {
            return redirect()->to('/admin/produtos')->with('success', 'Produto excluído com sucesso!');
        } else {
            return redirect()->to('/admin/produtos')->with('error', 'Erro ao excluir produto. Tente novamente.');
        }
    }

    // Toggle ativo/inativo via AJAX
    public function toggle($id)
    {
        $produto = $this->produtoModel->find($id);

        if (!$produto) {
            return $this->response->setJSON(['success' => false, 'message' => 'Produto não encontrado.']);
        }

        $novoStatus = $produto['disponivel'] ? 0 : 1;

        if ($this->produtoModel->update($id, ['disponivel' => $novoStatus])) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status atualizado com sucesso!',
                'status' => $novoStatus
            ]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Erro ao atualizar status.']);
        }
    }


}