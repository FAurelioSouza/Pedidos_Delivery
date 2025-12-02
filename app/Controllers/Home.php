<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProdutoModel;

class Home extends BaseController
{
    protected $categoriaModel;
    protected $produtoModel;

    public function __construct()
    {
        $this->categoriaModel = new CategoriaModel();
        $this->produtoModel = new ProdutoModel();
    }

    public function index()
    {
        $categorias = $this->categoriaModel
            ->where('ativo', 1)
            ->orderBy('nome', 'ASC')
            ->findAll();

        $produtos = $this->produtoModel
            ->select('produtos.*, categorias.nome as categoria_nome')
            ->join('categorias', 'categorias.id = produtos.categoria_id', 'left')
            ->where('produtos.disponivel', 1)
            ->where('categorias.ativo', 1)
            ->orderBy('categorias.nome, produtos.nome', 'ASC')
            ->findAll();

        $produtosPorCategoria = [];
        foreach ($produtos as $produto) {
            $categoriaId = $produto['categoria_id'];
            if (!isset($produtosPorCategoria[$categoriaId])) {
                $produtosPorCategoria[$categoriaId] = [
                    'categoria' => $produto['categoria_nome'],
                    'produtos' => []
                ];
            }
            $produtosPorCategoria[$categoriaId]['produtos'][] = $produto;
        }

        $data = [
            'title' => 'Delivery Express - Faça seu pedido',
            'categorias' => $categorias,
            'produtosPorCategoria' => $produtosPorCategoria
        ];

        return view('home', $data);
    }
}
