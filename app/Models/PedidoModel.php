<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    protected $table = 'pedidos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'cliente_nome', 
        'cliente_telefone', 
        'endereco', 
        'itens', 
        'total', 
        'status'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    public $status_opcoes = [
        'pendente' => 'Pendente',
        'confirmado' => 'Confirmado',
        'preparando' => 'Preparando',
        'saiu_entrega' => 'Saiu para Entrega',
        'entregue' => 'Entregue',
        'cancelado' => 'Cancelado'
    ];
    
    public function getRecentes($limit = 10)
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }
    
    public function getPorStatus($status)
    {
        return $this->where('status', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
    
    public function contarPorStatus()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pedidos');
        $builder->select('status, COUNT(*) as total');
        $builder->groupBy('status');
        
        $resultado = $builder->get()->getResultArray();
        
        $contadores = [];
        foreach ($resultado as $row) {
            $contadores[$row['status']] = $row['total'];
        }
        
        return $contadores;
    }
    
    public function atualizarStatus($id, $novoStatus)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pedidos');
        return $builder->where('id', $id)->update(['status' => $novoStatus]);
    }
}