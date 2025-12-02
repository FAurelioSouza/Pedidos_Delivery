<?php

namespace App\Controllers;

use App\Models\PedidoModel;

class AdminPedidos extends BaseController
{
    protected $pedidoModel;
    protected $session;

    public function __construct()
    {
        $this->pedidoModel = new PedidoModel();
        $this->session = \Config\Services::session();
    }

    private function verificarAuth()
    {
        if (!$this->session->get('admin_logged_in')) {
            return redirect()->to('/admin/login')->with('error', 'Faça login para acessar o painel.');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->verificarAuth()) return $redirect;

        $status = $this->request->getGet('status');
        $busca = $this->request->getGet('busca');

        $db = \Config\Database::connect();
        $builder = $db->table('pedidos');
        
        if ($status && $status !== 'todos') {
            $builder->where('status', $status);
        }

        if ($busca) {
            $builder->groupStart();
            $builder->like('cliente_nome', $busca);
            $builder->orLike('cliente_telefone', $busca);
            $builder->groupEnd();
        }

        $pedidos = $builder->orderBy('created_at', 'DESC')->limit(50)->get()->getResultArray();
        $pager = null;
        $db = \Config\Database::connect();
        $builder = $db->table('pedidos');
        $builder->select('status, COUNT(*) as total');
        $builder->groupBy('status');
        $resultado = $builder->get()->getResultArray();
        
        $contadores = [];
        foreach ($resultado as $row) {
            $contadores[$row['status']] = $row['total'];
        }

        $data = [
            'title' => 'Gerenciar Pedidos - Admin',
            'pedidos' => $pedidos,
            'pager' => $pager,
            'status_opcoes' => $this->pedidoModel->status_opcoes,
            'contadores' => $contadores,
            'status_atual' => $status,
            'busca_atual' => $busca
        ];

        return view('admin/pedidos/index', $data);
    }

    // Ver detalhes do pedido
    public function detalhes($id)
    {
        if ($redirect = $this->verificarAuth()) return $redirect;

        $db = \Config\Database::connect();
        $builder = $db->table('pedidos');
        $pedido = $builder->where('id', $id)->get()->getRowArray();

        if (!$pedido) {
            return redirect()->to('/admin/pedidos')->with('error', 'Pedido não encontrado.');
        }

        // Decodificar itens JSON
        $pedido['itens_array'] = json_decode($pedido['itens'], true);

        $data = [
            'title' => "Pedido #{$pedido['id']} - Admin",
            'pedido' => $pedido,
            'status_opcoes' => $this->pedidoModel->status_opcoes
        ];

        return view('admin/pedidos/detalhes', $data);
    }

    // Alterar status do pedido
    public function alterarStatus($id)
    {
        if ($redirect = $this->verificarAuth()) return $redirect;

        $novoStatus = $this->request->getPost('status');

        if (!$novoStatus || !array_key_exists($novoStatus, $this->pedidoModel->status_opcoes)) {
            return redirect()->back()->with('error', 'Status inválido.');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('pedidos');
        $pedido = $builder->where('id', $id)->get()->getRowArray();
        
        if (!$pedido) {
            return redirect()->to('/admin/pedidos')->with('error', 'Pedido não encontrado.');
        }

        if ($builder->where('id', $id)->update(['status' => $novoStatus])) {
            $statusNome = $this->pedidoModel->status_opcoes[$novoStatus];
            return redirect()->back()->with('success', "Status alterado para '{$statusNome}' com sucesso!");
        } else {
            return redirect()->back()->with('error', 'Erro ao alterar status.');
        }
    }

    // Dashboard com estatísticas
    public function dashboard()
    {
        if ($redirect = $this->verificarAuth()) return $redirect;

        $db = \Config\Database::connect();
        
        // Contar por status
        $builder = $db->table('pedidos');
        $builder->select('status, COUNT(*) as total');
        $builder->groupBy('status');
        $resultado = $builder->get()->getResultArray();
        
        $contadores = [];
        foreach ($resultado as $row) {
            $contadores[$row['status']] = $row['total'];
        }
        
        // Pedidos recentes
        $builder = $db->table('pedidos');
        $pedidosRecentes = $builder->orderBy('created_at', 'DESC')->limit(5)->get()->getResultArray();
        
        // Pedidos pendentes
        $builder = $db->table('pedidos');
        $pedidosPendentes = $builder->where('status', 'pendente')->orderBy('created_at', 'DESC')->get()->getResultArray();

        // Calcular estatísticas do dia
        $hoje = date('Y-m-d');
        
        $builder = $db->table('pedidos');
        $pedidosHoje = $builder->where('DATE(created_at)', $hoje)->countAllResults();
        
        $builder = $db->table('pedidos');
        $resultado = $builder->selectSum('total', 'total_hoje')
                           ->where('DATE(created_at)', $hoje)
                           ->get()
                           ->getRowArray();
        $totalHoje = $resultado['total_hoje'] ?? 0;

        $data = [
            'title' => 'Dashboard Pedidos - Admin',
            'contadores' => $contadores,
            'pedidos_recentes' => $pedidosRecentes,
            'pedidos_pendentes' => $pedidosPendentes,
            'status_opcoes' => $this->pedidoModel->status_opcoes,
            'pedidos_hoje' => $pedidosHoje,
            'total_hoje' => $totalHoje
        ];

        return view('admin/pedidos/dashboard', $data);
    }

    // Imprimir pedido
    public function imprimir($id)
    {
        if ($redirect = $this->verificarAuth()) return $redirect;

        $db = \Config\Database::connect();
        $builder = $db->table('pedidos');
        $pedido = $builder->where('id', $id)->get()->getRowArray();

        if (!$pedido) {
            return redirect()->to('/admin/pedidos')->with('error', 'Pedido não encontrado.');
        }

        $pedido['itens_array'] = json_decode($pedido['itens'], true);

        $data = [
            'title' => "Imprimir Pedido #{$pedido['id']}",
            'pedido' => $pedido
        ];

        return view('admin/pedidos/imprimir', $data);
    }
}