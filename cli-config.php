<?php
use Doctrine\ORM\Tools\Console\ConsoleRunner;
use Doctrine\ORM\Tools\Console\EntityManagerProvider\SingleManagerProvider;

// replace with file to your own project bootstrap
$entityManager = require_once __DIR__ . '/src/infra/bootstrap.php';

if (class_exists(SingleManagerProvider::class)) {
    // Doctrine ORM 3 / DBAL 4 compatibility
    Doctrine\ORM\Tools\Console\ConsoleRunner::run(
        new SingleManagerProvider($entityManager)
    );
} else {
    // Legacy support
    return ConsoleRunner::createHelperSet($entityManager);
}
