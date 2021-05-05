<?php


namespace Tests\UnitTests\RepositoryTests;

use Tests\TestClass;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__.'/../../../repository/CategoryRepository.php';

class EntryRepositoryTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function entryRepositoryInsertTests(): void {
        /* TODO */
        self::assertTrue(true);
    }
}