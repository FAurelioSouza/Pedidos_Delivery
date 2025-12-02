<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table = 'produtos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['categoria_id', 'nome', 'preco', 'disponivel'];
    protected $returnType = 'array';
    
    // Buscar produtos disponíveis
    public function getDisponiveis()
    {
        return $this->where('disponivel', 1)->findAll();
    }
    
    // Buscar produtos por categoria
    public function getPorCategoria($categoria_id)
    {
        return $this->where('categoria_id', $categoria_id)
                    ->where('disponivel', 1)
                    ->findAll();
    }
    
    // Buscar produtos com nome da categoria
    public function getComCategoria()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('produtos p');
        $builder->select('p.*, c.nome as categoria_nome');
        $builder->join('categorias c', 'c.id = p.categoria_id', 'left');
        $builder->where('p.disponivel', 1);
        $builder->orderBy('c.nome', 'ASC');
        $builder->orderBy('p.nome', 'ASC');
        
        return $builder->get()->getResultArray();
    }
    
    // Buscar por IDs (para carrinho)
    public function getPorIds($ids)
    {
        return $this->whereIn('id', $ids)->findAll();
    }
}