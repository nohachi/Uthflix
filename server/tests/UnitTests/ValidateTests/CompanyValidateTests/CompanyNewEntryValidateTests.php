<?php


namespace Tests\UnitTests\ValidateTests\CompanyValidateTests;

use Middlewares\CompanyValidate;
use Tests\TestClass;

require_once __DIR__.'/../../../TestClass.php';
require_once __DIR__.'/../../../../middlewares/validators/CompanyValidate.php';

class CompanyNewEntryValidateTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function companyNewEntryValidateTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        self::assertTrue(CompanyValidate::newEntry($entry), 'Must be valid');
    }

    /** @test */
    public function companyNewEntryWithNewContributorsValidateTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
            'new_contributors' => [
                [
                    'name' => 'Contributor 1',
                    'type' => 0,
                ],
            ],
        ];

        self::assertTrue(CompanyValidate::newEntry($entry), 'Must be valid');
    }

    /** @test */
    public function companyNewEntryNullEpisodesSeasonsValidateTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => null,
            'seasons' => null,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        self::assertTrue(CompanyValidate::newEntry($entry), 'Must be valid');
    }

    /** @test */
    public function companyNewEntryValidateNotEpisodesMissingSeasonsTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => 37,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        self::assertFalse(CompanyValidate::newEntry($entry), 'Must not be valid');
    }

    /** @test */
    public function companyNewEntryValidateMissingEpisodesNotSeasonsTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'seasons' => 3,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        self::assertFalse(CompanyValidate::newEntry($entry), 'Must not be valid');
    }

    /** @test */
    public function companyNewEntryValidateNoEpisodesSeasonsTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'description' => 'Description sample.',
            'duration' => 23,
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        self::assertTrue(CompanyValidate::newEntry($entry), 'Must be valid');
    }

    /** @test */
    public function companyNewEntryValidateEpisodesSeasonsZeroTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => 0,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        self::assertFalse(CompanyValidate::newEntry($entry), 'Must not be valid');
    }

    /** @test */
    public function companyNewEntryValidateInvalidTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => 37,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        self::assertFalse(CompanyValidate::newEntry($entry), 'Must not be valid');
    }

    /** @test */
    public function companyNewEntryValidateInvalidListTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => 37,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => 2,
        ];

        self::assertFalse(CompanyValidate::newEntry($entry), 'Must not be valid');
    }

    /** @test */
    public function companyNewEntryValidateEmptyTest(): void {
        $entry = [];

        self::assertFalse(CompanyValidate::newEntry($entry), 'Must not be valid');
    }

    /** @test */
    public function companyNewEntryWithInvalidNewContributorsValidateTest(): void {
        $entry = [
            'name' => 'Kimi ni Todoke',
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
            'new_contributors' => [
                [
                    'name' => 'Contributor 1',
                ],
            ],
        ];

        self::assertFalse(CompanyValidate::newEntry($entry), 'Must not be valid');
    }
}