<?php

declare(strict_types=1);

use Doctrine\ORM\Tools\SchemaTool;

require_once __DIR__ . '/vendor/autoload.php';

$entityManager = require __DIR__ . '/src/infra/bootstrap.php';

$schemaTool = new SchemaTool($entityManager);

$classes = $entityManager->getMetadataFactory()->getAllMetadata();

$schemaTool->createSchema($classes);

echo "Schema created successfully!\n";