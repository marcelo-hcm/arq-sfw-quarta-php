<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\EntityInterface;
use App\Domain\Preco;
use App\Domain\Produto;
use Doctrine\ORM\EntityManagerInterface;

class ProdutoService implements ServiceInterface
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function add(EntityInterface $entity): void
    {
        if (!$entity instanceof Produto) {
            throw new \InvalidArgumentException('Expected instance of Produto.');
        }

        $preco = new Preco($entity->getPreco(), $entity);
        $entity->addPreco($preco);

        $this->entityManager->persist($entity);
        $this->entityManager->flush();
    }

    public function remove(EntityInterface $entity): void
    {
        if (!$entity instanceof Produto) {
            throw new \InvalidArgumentException('Expected instance of Produto.');
        }

        $this->entityManager->remove($entity);
        $this->entityManager->flush();
    }

    /** @return Produto[] */
    public function list(): array
    {
        $qb = $this->entityManager->createQueryBuilder();
        $qb->select('p', 'h')
            ->from(Produto::class, 'p')
            ->leftJoin('p.historicoDePrecos', 'h')
            ->orderBy('p.nome', 'ASC')
            ->distinct();

        return $qb->getQuery()->getResult();
    }

    public function findByIndex(string $id): ?EntityInterface
    {
        $qb = $this->entityManager->createQueryBuilder();
        $qb->select('p', 'h')
            ->from(Produto::class, 'p')
            ->leftJoin('p.historicoDePrecos', 'h')
            ->addSelect('h')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->setMaxResults(1);

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function edit(string $id, EntityInterface $entity): void
    {
        if (!$entity instanceof Produto) {
            throw new \InvalidArgumentException('Expected instance of Produto.');
        }

        /** @var Produto|null $produtoExistente */
        $produtoExistente = $this->entityManager->find(Produto::class, $id);

        if ($produtoExistente === null) {
            throw new \RuntimeException(sprintf('Produto com ID %s não encontrado.', $id));
        }

        $produtoExistente->setNome($entity->getNome());
        $produtoExistente->setMarca($entity->getMarca());
        $produtoExistente->setDescricao($entity->getDescricao());
        $produtoExistente->setSku($entity->getSku());

        if ($produtoExistente->getPreco() !== $entity->getPreco()) {
            $produtoExistente->setPreco($entity->getPreco());
            $novoPreco = new Preco($entity->getPreco(), $produtoExistente);
            $produtoExistente->addPreco($novoPreco);
        }

        $this->entityManager->flush();
    }
}
