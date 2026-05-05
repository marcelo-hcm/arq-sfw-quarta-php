<?php

declare(strict_types=1);

namespace App\Domain;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'produtos')]
class Produto implements EntityInterface
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36, unique: true)]
    private string $id;

    #[ORM\Column(type: 'string', length: 64, unique: true)]
    private string $sku;

    #[ORM\Column(type: 'string', length: 255)]
    private string $nome;

    #[ORM\Column(type: 'string', length: 128, nullable: true)]
    private ?string $marca = null;

    #[ORM\Column(type: 'string', length: 1024, nullable: true)]
    private ?string $descricao = null;

    #[ORM\Column(type: 'float')]
    private float $preco;

    #[ORM\OneToMany(mappedBy: 'produto', targetEntity: Preco::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['dataAtual' => 'DESC'])]
    private Collection $historicoDePrecos;

    public function __construct(string $sku, string $nome, float $preco, ?string $marca = null, ?string $descricao = null)
    {
        $this->id = Uuid::uuid4()->toString();
        $this->sku = $sku;
        $this->nome = $nome;
        $this->preco = $preco;
        $this->marca = $marca;
        $this->descricao = $descricao;
        $this->historicoDePrecos = new ArrayCollection();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function setSku(string $sku): self
    {
        $this->sku = $sku;

        return $this;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    public function getMarca(): ?string
    {
        return $this->marca;
    }

    public function setMarca(?string $marca): self
    {
        $this->marca = $marca;

        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): self
    {
        $this->descricao = $descricao;

        return $this;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function setPreco(float $preco): self
    {
        $this->preco = $preco;

        return $this;
    }

    public function getHistoricoDePrecos(): Collection
    {
        return $this->historicoDePrecos;
    }

    public function addPreco(Preco $preco): self
    {
        if (!$this->historicoDePrecos->contains($preco)) {
            $this->historicoDePrecos->add($preco);
            $preco->setProduto($this);
        }

        return $this;
    }

    public function removePreco(Preco $preco): self
    {
        if ($this->historicoDePrecos->removeElement($preco)) {
            if ($preco->getProduto() === $this) {
                $preco->setProduto(null);
            }
        }

        return $this;
    }
}
