<?php


namespace Tests\UnitTests\RepositoryTests;

use Repository\EntryRepository;
use Tests\TestClass;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__.'/../../../repository/EntryRepository.php';
require_once __DIR__.'/../../../repository/Repository.php';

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
            'contributors' => [
                [
                    'id' => 3,
                    'type' => 'Main',
                ],
                [
                    'id' => 7,
                    'type' => 'Main',
                ],
            ],
        ];

        $result = EntryRepository::insertEntryFull($this->conn, $entry);
        self::assertTrue($result, 'Must be successful.');

        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']], ['id']);
        self::assertNotEmpty($result, 'Entry must exist in the database.');
    }

    /** @test */
    public function entryRepositoryGetEntrysCategoriesTests(): void {
        $entry_id = 1;

        $result = EntryRepository::getEntrysCategories($this->conn, $entry_id);

        self::assertNotNull($result, 'Must be successful.');
        self::assertArrayHasKey('id', $result[0], 'Result must have category id.');
        self::assertArrayHasKey('name', $result[0], 'Result must have category name.');
    }

    /** @test */
    public function entryRepositoryGetEntrysContributorsTests(): void {

        $entry_id = 1;

        $result = EntryRepository::getEntrysContributors($this->conn, $entry_id);

        self::assertNotNull($result, 'Must be successful.');
        self::assertArrayHasKey('id', $result[0], 'Result must have category id.');
        self::assertArrayHasKey('name', $result[0], 'Result must have category name.');
    }

    /** @test */
    public function entryRepositoryUpdateEntryFullTests(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'company_id' => 2,
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [
                [
                    'id' => 3,
                    'type' => 'Main',
                ],
                [
                    'id' => 7,
                    'type' => 'Main',
                ],
            ],
        ];

        $entry_id = 1;

        $result = EntryRepository::updateEntryFull($this->conn, $entry_id, $entry);

        self::assertNotNull($result, 'Must be successful.');

        $result = EntryRepository::getEntrysContributors($this->conn, $entry_id);

        self::assertArrayHasKey('id', $result[0], 'Result must have contributor id.');
        self::assertArrayHasKey('name', $result[0], 'Result must have contributor name.');

        $result = EntryRepository::getEntrysCategories($this->conn, $entry_id);
        self::assertArrayHasKey('id', $result[0], 'Result must have contributor id.');
        self::assertArrayHasKey('name', $result[0], 'Result must have contributor name.');
    }

    /** @test */
    public function entryRepositoryUpdateToMovieTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'company_id' => 2,
            'episodes' => null,
            'seasons' => null,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [
                [
                    'id' => 3,
                    'type' => 'Main',
                ],
                [
                    'id' => 7,
                    'type' => 'Main',
                ],
            ],
        ];

        $entry_id = 1;

        $result = EntryRepository::updateEntryFull($this->conn, $entry_id, $entry);
        self::assertTrue($result, 'Must be successful.');

        $result = EntryRepository::getEntryById($this->conn, $entry_id, ['id', 'episodes', 'seasons']);
        self::assertNotEmpty($result, 'Entry must exist in the database.');
        self::assertEquals($entry['episodes'], $result['episodes'], 'Episodes must\'ve been updated.');
        self::assertEquals($entry['seasons'], $result['seasons'], 'Seasons must\'ve been updated.');
    }

    /** @test */
    public function entryRepositoryGetByCompanyTest(): void {
        $company_id = 2;

        $result = EntryRepository::getEntriesByCompany($this->conn, $company_id);
        self::assertNotEmpty($result, 'Must be successful.');
        self::assertEquals('K-On!', $result[0]['name'], 'Must be K-On!.');
        self::assertEquals('Music', $result[0]['categories'][0]['name'], 'Must be Music.');
        self::assertEquals('Paul A. Auten', $result[0]['contributors'][0]['name'], 'Must be Paul A. Auten.');
    }
}