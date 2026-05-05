<?php

declare(strict_types=1);

namespace App\Domain;

use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'precos')]
class Preco implements EntityInterface
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36, unique: true)]
    private string $id;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $dataAtual;

    #[ORM\Column(type: 'float')]
    private float $preco;

    #[ORM\ManyToOne(targetEntity: Produto::class, inversedBy: 'historicoDePrecos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Produto $produto = null;

    public function __construct(float $preco, Produto $produto, ?\DateTimeImmutable $dataAtual = null)
    {
        $this->id = Uuid::uuid4()->toString();
        $this->preco = $preco;
        $this->dataAtual = $dataAtual ?? new \DateTimeImmutable();
        $this->setProduto($produto);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getDataAtual(): \DateTimeImmutable
    {
        return $this->dataAtual;
    }

    public function setDataAtual(\DateTimeImmutable $dataAtual): self
    {
        $this->dataAtual = $dataAtual;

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

    public function getProduto(): ?Produto
    {
        return $this->produto;
    }

    public function setProduto(?Produto $produto): self
    {
        if ($produto === null) {
            $this->produto = null;
            return $this;
        }

        $this->produto = $produto;

        if (!$produto->getHistoricoDePrecos()->contains($this)) {
            $produto->addPreco($this);
        }

        return $this;
    }
}
