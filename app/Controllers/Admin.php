<?php

namespace App\Controllers;

use App\Models\AdminUserModel;
use App\Models\PedidoModel;
use App\Models\CategoriaModel;
use App\Models\ProdutoModel;

class Admin extends BaseController
{
    protected $adminUserModel;
    protected $session;

    public function __construct()
    {
        $this->adminUserModel = new AdminUserModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        if ($this->session->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return $this->login();
    }

    public function login()
    {
        return view('admin/login');
    }

    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (!$username || !$password) {
            return redirect()->back()->with('error', 'Por favor, preencha todos os campos.');
        }

        $user = $this->adminUserModel->verificarLogin($username, $password);

        if ($user) {
            $this->session->set([
                'admin_id' => $user['id'],
                'admin_username' => $user['username'],
                'admin_logged_in' => true
            ]);

            return redirect()->to('/admin/dashboard')->with('success', 'Login realizado com sucesso!');
        } else {
            return redirect()->back()->with('error', 'Usuário ou senha inválidos.');
        }
    }

    public function dashboard()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin');
        }

        $pedidoModel = new PedidoModel();
        $categoriaModel = new CategoriaModel();
        $produtoModel = new ProdutoModel();

        $data = [
            'title' => 'Dashboard - Admin',
            'pageTitle' => 'Dashboard',
            'total_pedidos' => $pedidoModel->countAllResults(),
            'total_categorias' => $categoriaModel->countAllResults(),
            'total_produtos' => $produtoModel->countAllResults(),
            'pedidos_recentes' => $pedidoModel->getRecentes(5),
            'pedidos_por_status' => $pedidoModel->contarPorStatus()
        ];

        return view('admin/dashboard', $data);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/admin')->with('success', 'Logout realizado com sucesso!');
    }

    private function isLoggedIn()
    {
        return $this->session->get('admin_logged_in') === true;
    }

    public function _remap($method, ...$params)
    {
        $publicMethods = ['index', 'login', 'authenticate'];

        if (!in_array($method, $publicMethods) && !$this->isLoggedIn()) {
            return redirect()->to('/admin')->with('error', 'Você precisa fazer login para acessar esta área.');
        }
        if (method_exists($this, $method)) {
            return $this->{$method}(...$params);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}