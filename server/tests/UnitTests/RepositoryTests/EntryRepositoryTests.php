<?php


namespace Tests\UnitTests\RepositoryTests;

use Repository\EntryRepository;
use Repository\Repository;
use Tests\TestClass;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__ . '/../../../repository/EntryRepository.php';
require_once __DIR__ . '/../../../repository/Repository.php';

class EntryRepositoryTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function entryRepositoryInsertTests(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'company_id' => 2,
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $result = EntryRepository::insertEntryFull($this->conn, $entry);
        self::assertTrue($result, 'Must be successful.');

        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']], ['id']);
        self::assertNotEmpty($result, 'Entry must exist in the database.');
    }

    /** @test */
    public function entryRepositoryGetEntrysCategoriesTests(): void {
        $entry = [
            'name' => 'Kimi ni Todoke 2',
            'company_id' => 2,
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        EntryRepository::insertEntryFull($this->conn, $entry);
        $result = EntryRepository::getEntrysCategories($this->conn, ['name' => $entry['name']]);

        self::assertNotNull($result, 'Must be successful.');
        self::assertArrayHasKey('id', $result[0], 'Result must have category id.');
        self::assertArrayHasKey('name', $result[0], 'Result must have category name.');
    }

    /** @test */
    public function entryRepositoryGetEntrysContributorsTests(): void {
        $entry = [
            'name' => 'Kimi ni Todoke 3',
            'company_id' => 2,
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        EntryRepository::insertEntryFull($this->conn, $entry);
        $result = EntryRepository::getEntrysContributors($this->conn, ['name' => $entry['name']]);

        self::assertNotNull($result, 'Must be successful.');
        self::assertArrayHasKey('id', $result[0], 'Result must have category id.');
        self::assertArrayHasKey('name', $result[0], 'Result must have category name.');
    }
}