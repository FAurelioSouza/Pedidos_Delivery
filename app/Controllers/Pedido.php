<?php

namespace App\Controllers;

use App\Models\PedidoModel;
use App\Models\ProdutoModel;

class Pedido extends BaseController
{
    protected $pedidoModel;
    protected $produtoModel;

    public function __construct()
    {
        $this->pedidoModel = new PedidoModel();
        $this->produtoModel = new ProdutoModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Finalizar Pedido - Delivery Express'
        ];

        return view('pedido', $data);
    }

    public function finalizar()
    {
        $rules = [
            'cliente_nome' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'O nome é obrigatório.',
                    'min_length' => 'O nome deve ter pelo menos 3 caracteres.',
                    'max_length' => 'O nome não pode exceder 100 caracteres.'
                ]
            ],
            'cliente_telefone' => [
                'rules' => 'required|min_length[10]|max_length[20]',
                'errors' => [
                    'required' => 'O telefone é obrigatório.',
                    'min_length' => 'Digite um telefone válido.',
                    'max_length' => 'Telefone muito longo.'
                ]
            ],
            'endereco' => [
                'rules' => 'required|min_length[10]|max_length[500]',
                'errors' => [
                    'required' => 'O endereço é obrigatório.',
                    'min_length' => 'Digite um endereço completo.',
                    'max_length' => 'Endereço muito longo.'
                ]
            ]
        ];

        $itensJson = $this->request->getPost('itens');
        $itens = json_decode($itensJson, true);

        if (empty($itensJson) || empty($itens)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Carrinho vazio. Adicione produtos antes de finalizar.');
        }
        $nome = $this->request->getPost('cliente_nome');
        $telefone = $this->request->getPost('cliente_telefone');
        $endereco = $this->request->getPost('endereco');

        $erros = [];
        
        if (empty($nome) || strlen($nome) < 3) {
            $erros['cliente_nome'] = 'O nome é obrigatório e deve ter pelo menos 3 caracteres.';
        }
        
        if (empty($telefone) || strlen($telefone) < 10) {
            $erros['cliente_telefone'] = 'O telefone é obrigatório e deve ser válido.';
        }
        
        if (empty($endereco) || strlen($endereco) < 10) {
            $erros['endereco'] = 'O endereço é obrigatório e deve ser completo.';
        }

        if (!empty($erros)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $erros);
        }

        $total = 0;
        $itensValidados = [];
        
        foreach ($itens as $item) {
            $produto = $this->produtoModel->find($item['id']);
            
            if (!$produto || !$produto['disponivel']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Produto '{$item['nome']}' não está mais disponível.");
            }

            if (abs($produto['preco'] - $item['preco']) > 0.01) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "O preço do produto '{$item['nome']}' foi alterado. Atualize seu carrinho.");
            }

            $subtotal = $produto['preco'] * $item['quantidade'];
            $total += $subtotal;

            $itensValidados[] = [
                'id' => $produto['id'],
                'nome' => $produto['nome'],
                'preco' => $produto['preco'],
                'quantidade' => $item['quantidade'],
                'subtotal' => $subtotal
            ];
        }

        // Salvar pedido no banco usando query manual para evitar problemas
        $db = \Config\Database::connect();
        
        $dadosPedido = [
            'cliente_nome' => $nome,
            'cliente_telefone' => $telefone,
            'endereco' => $endereco,
            'itens' => json_encode($itensValidados),
            'total' => $total,
            'status' => 'pendente',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $builder = $db->table('pedidos');
        $pedidoId = $builder->insert($dadosPedido) ? $db->insertID() : false;

        if ($pedidoId) {
            return redirect()->to("/pedido/sucesso/{$pedidoId}")
                ->with('success', 'Pedido realizado com sucesso!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erro ao processar pedido. Tente novamente.');
        }
    }

    public function sucesso($pedidoId)
    {
        $pedido = $this->pedidoModel->find($pedidoId);

        if (!$pedido) {
            return redirect()->to('/')->with('error', 'Pedido não encontrado.');
        }

        $data = [
            'title' => 'Pedido Realizado - Delivery Express',
            'pedido' => $pedido,
            'itens' => json_decode($pedido['itens'], true)
        ];

        return view('pedido_sucesso', $data);
    }
}