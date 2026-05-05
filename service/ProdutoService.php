<?php

require_once __DIR__ . '/ServiceInterface.php';
require_once __DIR__ . '/../domain/EntityInterface.php';
require_once __DIR__ . '/../domain/produto.php';

class ProdutoService implements ServiceInterface {
    private array $produtos = [];

    public function add(EntityInterface $produto) {
    $this->produtos[] = $produto;
    }

    public function remove(EntityInterface $produto) {
        foreach ($this->produtos as $key => $p) {
            if ($p === $produto) {
                unset($this->produtos[$key]);
                break;
            }
        }
    }

    public function list() {
        return $this->produtos;
    }

    public function edit(EntityInterface $produto) {
        // Implementar lógica de edição, por exemplo, encontrar o produto pelo SKU e atualizar seus dados
    }

}