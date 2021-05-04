<?php


namespace UnitTests\RepositoryTests\UserRepositoryTests;

use Repository\CategoryRepository;
use Repository\Repository;
use Repository\UserRepository;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__ . '/RepositoryTestsClass.php';
require_once __DIR__ . '/../../../repository/CategoryRepository.php';

class EntryRepositoryTests extends RepositoryTestsClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function entryRepositoryInsertTests(): void { /* TODO */ }
}