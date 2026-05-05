<?php

declare(strict_types=1);

use App\Domain\Produto;
use App\Service\ProdutoService;

require_once __DIR__ . '/vendor/autoload.php';
$entityManager = require __DIR__ . '/src/infra/bootstrap.php';

$produtoService = new ProdutoService($entityManager);

$produtos = $produtoService->list();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .preco { text-align: right; }
    </style>
</head>
<body>
    <h1>Dashboard de Produtos</h1>
    <p>Total de produtos: <?php echo count($produtos); ?></p>

    <?php if (count($produtos) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>SKU</th>
                    <th>Nome</th>
                    <th>Marca</th>
                    <th>Descrição</th>
                    <th>Preço Atual</th>
                    <th>Histórico de Preços</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produto->getId()); ?></td>
                        <td><?php echo htmlspecialchars($produto->getSku()); ?></td>
                        <td><?php echo htmlspecialchars($produto->getNome()); ?></td>
                        <td><?php echo htmlspecialchars($produto->getMarca() ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($produto->getDescricao() ?? 'N/A'); ?></td>
                        <td class="preco">R$ <?php echo number_format($produto->getPreco(), 2, ',', '.'); ?></td>
                        <td>
                            <?php foreach ($produto->getHistoricoDePrecos() as $preco): ?>
                                <div><?php echo $preco->getDataAtual()->format('Y-m-d H:i:s'); ?> - R$ <?php echo number_format($preco->getPreco(), 2, ',', '.'); ?></div>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum produto cadastrado.</p>
    <?php endif; ?>
</body>
</html>