<?php

declare(strict_types=1);

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

require_once __DIR__ . '/../../vendor/autoload.php';

/**
 * Cria e retorna o EntityManager do Doctrine configurado para SQLite.
 *
 * @return EntityManager
 */
function createEntityManager(): EntityManager
{
    $paths = [__DIR__ . '/../../src/Domain'];
    $isDevMode = true;

    $cache = new ArrayAdapter();

    $config = ORMSetup::createAttributeMetadataConfiguration(
        $paths,
        $isDevMode,
        null,
        $cache,
        false
    );

    $connection = [
        'driver' => 'pdo_sqlite',
        'path' => __DIR__ . '/../../produtos.sqlite',
    ];

    return EntityManager::create($connection, $config);
}

return createEntityManager();
