<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
            .container { margin: 20px; }
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            margin: 0;
            color: #333;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .pedido-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-box h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        
        .info-box p {
            margin: 5px 0;
        }
        
        .status-box {
            text-align: center;
            padding: 15px;
            border: 2px solid #333;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .status {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status.pendente { color: #f57c00; }
        .status.confirmado { color: #0277bd; }
        .status.preparando { color: #1976d2; }
        .status.saiu_entrega { color: #616161; }
        .status.entregue { color: #388e3c; }
        .status.cancelado { color: #d32f2f; }
        
        .itens-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .itens-table th,
        .itens-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        
        .itens-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        .itens-table .text-center {
            text-align: center;
        }
        
        .itens-table .text-right {
            text-align: right;
        }
        
        .total-row {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Botões de Ação (não imprime) -->
        <div class="no-print" style="text-align: center; margin-bottom: 20px;">
            <button onclick="window.print()" class="btn">🖨️ Imprimir</button>
            <a href="/admin/pedidos/detalhes/<?= $pedido['id'] ?>" class="btn">← Voltar</a>
        </div>
        
        <!-- Cabeçalho -->
        <div class="header">
            <h1>🍕 DELIVERY EXPRESS</h1>
            <p>Sistema de Delivery</p>
            <p><strong>COMPROVANTE DE PEDIDO</strong></p>
        </div>
        
        <!-- Status -->
        <div class="status-box">
            <div class="status <?= $pedido['status'] ?>">
                Status: <?= strtoupper($pedido['status']) ?>
            </div>
            <p style="margin: 10px 0 0 0;">
                Pedido #<?= $pedido['id'] ?> - 
                <?= date('d/m/Y H:i:s', strtotime($pedido['created_at'])) ?>
            </p>
        </div>
        
        <!-- Informações do Pedido -->
        <div class="pedido-info">
            <div class="info-box">
                <h3>👤 CLIENTE</h3>
                <p><strong>Nome:</strong> <?= esc($pedido['cliente_nome']) ?></p>
                <p><strong>Telefone:</strong> <?= esc($pedido['cliente_telefone']) ?></p>
            </div>
            
            <div class="info-box">
                <h3>💰 VALORES</h3>
                <p><strong>Total do Pedido:</strong></p>
                <p style="font-size: 20px; color: #388e3c; font-weight: bold;">
                    R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                </p>
            </div>
        </div>
        
        <!-- Endereço de Entrega -->
        <div class="info-box" style="margin-bottom: 30px;">
            <h3>📍 ENDEREÇO DE ENTREGA</h3>
            <p><?= nl2br(esc($pedido['endereco'])) ?></p>
        </div>
        
        <!-- Itens do Pedido -->
        <h3>🛒 ITENS DO PEDIDO</h3>
        <table class="itens-table">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th class="text-center">Qtd</th>
                    <th class="text-right">Preço Unit.</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedido['itens_array'] as $item): ?>
                    <tr>
                        <td><?= esc($item['nome']) ?></td>
                        <td class="text-center"><?= $item['quantidade'] ?></td>
                        <td class="text-right">R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                        <td class="text-right">R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
                    <td class="text-right">
                        <strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong>
                    </td>
                </tr>
            </tfoot>
        </table>
        
        <!-- Instruções -->
        <div class="info-box">
            <h3>📝 OBSERVAÇÕES</h3>
            <p>• Tempo estimado de entrega: 30-45 minutos</p>
            <p>• Em caso de dúvidas, entre em contato conosco</p>
            <p>• Guarde este comprovante até a entrega do pedido</p>
        </div>
        
        <!-- Rodapé -->
        <div class="footer">
            <p>Delivery Express - Sistema de Delivery</p>
            <p>Impresso em: <?= date('d/m/Y H:i:s') ?></p>
            <p>Este é um comprovante de pedido gerado automaticamente</p>
        </div>
    </div>
    
    <script>
        // Auto-imprimir quando a página carregar (opcional)
        // window.onload = function() { window.print(); }
        
        // Voltar para a página anterior após imprimir
        window.onafterprint = function() {
            // Opcional: fechar a aba ou voltar
            // window.close();
        }
    </script>
</body>
</html>