<?php

require_once __DIR__ . '/../domain/EntityInterface.php';

interface ServiceInterface {
    public function add(EntityInterface $entity);
    public function remove(EntityInterface $entity);
    public function list();
    public function edit(EntityInterface $entity);
}