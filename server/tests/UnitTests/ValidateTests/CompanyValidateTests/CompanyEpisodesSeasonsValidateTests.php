<?php


namespace UnitTests\ValidateTests\CompanyValidateTests;

use Middlewares\CompanyValidate;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../../RepositoryTests/RepositoryTestsClass.php';
require_once __DIR__.'/../../../../middlewares/validators/CompanyValidate.php';

class CompanyEpisodesSeasonsValidateTests extends RepositoryTestsClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function companyValidateEpisodesSeasonsTest(): void {
        $entry = [
            'episodes' => 37,
            'seasons' => 3,
        ];

        self::assertTrue(CompanyValidate::validateEpisodesSeasons($entry), 'Must be valid');
    }

    /** @test */
    public function companyValidateSeasonsEmptyTest(): void {
        $entry = [];

        self::assertTrue(CompanyValidate::validateEpisodesSeasons($entry), 'Must be valid');
    }

    /** @test */
    public function companyValidateEpisodesSeasonsZeroTest(): void {
        $entry = [
            'episodes' => 37,
            'seasons' => 0,
        ];

        self::assertFalse(CompanyValidate::validateEpisodesSeasons($entry), 'Must not be valid');
    }

    /** @test */
    public function companyValidateEpisodesZeroSeasonsZeroTest(): void {
        $entry = [
            'episodes' => 0,
            'seasons' => 3,
        ];

        self::assertFalse(CompanyValidate::validateEpisodesSeasons($entry), 'Must not be valid');
    }

    /** @test */
    public function companyValidateZeroTest(): void {
        $entry = [
            'episodes' => 0,
            'seasons' => 0,
        ];

        self::assertFalse(CompanyValidate::validateEpisodesSeasons($entry), 'Must not be valid');
    }

    /** @test */
    public function companyValidateSeasonsNoEpisodesTest(): void {
        $entry = [
            'seasons' => 3,
        ];

        self::assertFalse(CompanyValidate::validateEpisodesSeasons($entry), 'Must not be valid');
    }

    /** @test */
    public function companyValidateEpisodesNoSeasonsTest(): void {
        $entry = [
            'episodes' => 37,
        ];

        self::assertFalse(CompanyValidate::validateEpisodesSeasons($entry), 'Must not be valid');
    }
}