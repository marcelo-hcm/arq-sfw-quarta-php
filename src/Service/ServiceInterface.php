<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\EntityInterface;

interface ServiceInterface
{
    public function add(EntityInterface $entity): void;

    public function remove(EntityInterface $entity): void;

    /** @return EntityInterface[] */
    public function list(): array;

    public function findByIndex(string $id): ?EntityInterface;

    public function edit(string $id, EntityInterface $entity): void;
}
