<?php

require_once __DIR__ . '/EntityInterface.php';
class Produto implements EntityInterface{
    private string $sku;
    private string $nome;
    private string $marca;
    private string $descricao;
    private float $preco;

    private array $HistoricoDePrecos;


    public function __construct(string $sku, string $nome, string $marca, string $descricao, float $preco) {
        $this->sku = $sku;
        $this->nome = $nome;
        $this->marca = $marca;
        $this->descricao = $descricao;
        $this->preco = $preco;
        $this->HistoricoDePrecos = [];
    }

    // Getters
    public function getSku(): string {
        return $this->sku;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function getMarca(): string {
        return $this->marca;
    }

    public function getDescricao(): string {
        return $this->descricao;
    }

    public function getPreco(): float {
        return $this->preco;
    }

    public function getHistoricoDePrecos(): array {
        return $this->HistoricoDePrecos;
    }

    // Setters
    public function setSku(string $sku): void {
        $this->sku = $sku;
    }

    public function setNome(string $nome): void {
        $this->nome = $nome;
    }

    public function setMarca(string $marca): void {
        $this->marca = $marca;
    }

    public function setDescricao(string $descricao): void {
        $this->descricao = $descricao;
    }

    public function setPreco(float $preco): void {
        $this->preco = $preco;
    }

    // Método para adicionar preço ao histórico
    public function addPreco(float $preco): void {
        $this->HistoricoDePrecos[] = $preco;
    }
}