<?php

declare(strict_types=1);

use App\Domain\Produto;
use App\Service\ProdutoService;

require_once __DIR__ . '/vendor/autoload.php';
$entityManager = require __DIR__ . '/src/infra/bootstrap.php';

$produtoService = new ProdutoService($entityManager);

function prompt(string $message): string
{
    if (function_exists('readline')) {
        $value = readline($message);
    } else {
        echo $message;
        $value = fgets(STDIN);
    }

    return $value === false ? '' : trim($value);
}

function promptFloat(string $message): float
{
    while (true) {
        $value = prompt($message);

        if ($value === '') {
            echo "Valor inválido. Tente novamente.\n";
            continue;
        }

        $floatValue = filter_var($value, FILTER_VALIDATE_FLOAT);

        if ($floatValue === false) {
            echo "Valor inválido. Use um número com ponto decimal.\n";
            continue;
        }

        return $floatValue;
    }
}

function promptOptional(string $message): ?string
{
    $value = prompt($message);
    return $value === '' ? null : $value;
}

function selectProduto(array $produtos): ?Produto
{
    if (count($produtos) === 0) {
        echo "Nenhum produto cadastrado.\n";
        return null;
    }

    foreach ($produtos as $index => $produto) {
        printf("[%d] %s (SKU: %s)\n", $index + 1, $produto->getNome(), $produto->getSku());
    }

    $selection = prompt("Escolha o número do produto: ");
    $index = filter_var($selection, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => count($produtos)]]);

    if ($index === false) {
        echo "Seleção inválida.\n";
        return null;
    }

    return $produtos[$index - 1];
}

function adicionarProduto(ProdutoService $service): void
{
    $sku = prompt("SKU: ");
    $nome = prompt("Nome: ");
    $marca = promptOptional("Marca (opcional): ");
    $descricao = promptOptional("Descrição (opcional): ");
    $preco = promptFloat("Preço: ");

    $produto = new Produto($sku, $nome, $preco, $marca, $descricao);
    $service->add($produto);

    echo "Produto adicionado com sucesso.\n";
}

function listarProdutos(ProdutoService $service): void
{
    $produtos = $service->list();

    if (count($produtos) === 0) {
        echo "Nenhum produto cadastrado.\n";
        return;
    }

    foreach ($produtos as $index => $produto) {
        printf("\n[%d] %s\n", $index + 1, $produto->getNome());
        echo "ID: " . $produto->getId() . "\n";
        echo "SKU: " . $produto->getSku() . "\n";
        echo "Marca: " . ($produto->getMarca() ?? 'N/A') . "\n";
        echo "Descrição: " . ($produto->getDescricao() ?? 'N/A') . "\n";
        echo "Preço atual: R$ " . number_format($produto->getPreco(), 2, ',', '.') . "\n";
        echo "Histórico de preços:\n";

        $precos = $produto->getHistoricoDePrecos()->toArray();
        usort($precos, fn($a, $b) => $b->getDataAtual() <=> $a->getDataAtual());

        foreach ($precos as $preco) {
            echo "  - " . $preco->getDataAtual()->format('Y-m-d H:i:s') . " -> R$ " . number_format($preco->getPreco(), 2, ',', '.') . "\n";
        }
    }

    echo "\n";
}

function editarProduto(ProdutoService $service): void
{
    $produtos = $service->list();
    $produto = selectProduto($produtos);

    if ($produto === null) {
        return;
    }

    $novoSku = prompt("Novo SKU [" . $produto->getSku() . "]: ");
    $novoNome = prompt("Novo Nome [" . $produto->getNome() . "]: ");
    $novaMarca = promptOptional("Nova Marca [" . ($produto->getMarca() ?? 'N/A') . "] (opcional): ");
    $novaDescricao = promptOptional("Nova Descrição [" . ($produto->getDescricao() ?? 'N/A') . "] (opcional): ");
    $novoPreco = promptFloat("Novo Preço [" . number_format($produto->getPreco(), 2, ',', '.') . "]: ");

    $produtoAtualizado = new Produto(
        $novoSku !== '' ? $novoSku : $produto->getSku(),
        $novoNome !== '' ? $novoNome : $produto->getNome(),
        $novoPreco,
        $novaMarca ?? $produto->getMarca(),
        $novaDescricao ?? $produto->getDescricao()
    );

    $service->edit($produto->getId(), $produtoAtualizado);
    echo "Produto atualizado com sucesso.\n";
}

function deletarProduto(ProdutoService $service): void
{
    $produtos = $service->list();
    $produto = selectProduto($produtos);

    if ($produto === null) {
        return;
    }

    $service->remove($produto);
    echo "Produto removido com sucesso.\n";
}

function atualizarPreco(ProdutoService $service): void
{
    $produtos = $service->list();
    $produto = selectProduto($produtos);

    if ($produto === null) {
        return;
    }

    $novoPreco = promptFloat("Novo preço para " . $produto->getNome() . ": ");
    $produtoAtualizado = new Produto(
        $produto->getSku(),
        $produto->getNome(),
        $novoPreco,
        $produto->getMarca(),
        $produto->getDescricao()
    );

    $service->edit($produto->getId(), $produtoAtualizado);
    echo "Preço atualizado com sucesso.\n";
}

while (true) {
    echo "\n=== CLI de Produtos ===\n";
    echo "1 - Adicionar um novo produto\n";
    echo "2 - Listar os produtos\n";
    echo "3 - Editar um produto\n";
    echo "4 - Deletar um produto\n";
    echo "5 - Atualizar apenas o preço de um produto\n";
    echo "0 - Sair\n";

    $option = prompt("Escolha uma opção: ");

    switch ($option) {
        case '1':
            adicionarProduto($produtoService);
            break;
        case '2':
            listarProdutos($produtoService);
            break;
        case '3':
            editarProduto($produtoService);
            break;
        case '4':
            deletarProduto($produtoService);
            break;
        case '5':
            atualizarPreco($produtoService);
            break;
        case '0':
            echo "Saindo...\n";
            exit(0);
        default:
            echo "Opção inválida. Tente novamente.\n";
    }
}
