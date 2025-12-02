<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nome', 'ativo'];
    protected $returnType = 'array';
    
    // Buscar categorias ativas
    public function getAtivas()
    {
        return $this->where('ativo', 1)->findAll();
    }
    
    // Buscar categoria com produtos
    public function getComProdutos($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('categorias c');
        $builder->select('c.*, COUNT(p.id) as total_produtos');
        $builder->join('produtos p', 'p.categoria_id = c.id', 'left');
        $builder->where('c.id', $id);
        $builder->groupBy('c.id');
        
        return $builder->get()->getRowArray();
    }
}