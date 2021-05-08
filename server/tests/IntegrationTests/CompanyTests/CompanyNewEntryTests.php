<?php

namespace Tests\IntegrationTests\AdminTests;

use Repository\EntryRepository;
use Repository\ContributorRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__.'/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__.'/../../../utils.php';
include_once __DIR__.'/../../../repository/EntryRepository.php';
include_once __DIR__.'/../../../repository/ContributorRepository.php';

class CompanyNewEntryTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function newEntryTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'Kimi ni Todoke 4',
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $request = new_session($company_data);
        $request = Requests::post(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']]);
        self::assertNotEmpty($result, 'Entry must be in the database.');
    }

    /**
     * @test
     * @group a
     */
    public function newEntryNewContributorsTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'Kimi ni Todoke 4',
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
                [
                    'name' => 'Contributor 2',
                    'type' => 1,
                ],
            ]
        ];

        $request = new_session($company_data);
        $request = Requests::post(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']]);
        self::assertNotEmpty($result, 'Entry must be in the database.');

        $result = ContributorRepository::getContributor($this->conn, ['name' => 'Contributor 1']);
        self::assertNotNull($result, 'Contributor must\'ve been added.');

        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']], ['id']);
        $result = EntryRepository::getEntrysContributors($this->conn, $result['id']);
        self::assertCount(7, $result, 'New contributors must\'ve been added.');
    }

    /** @test */
    public function newEntryMovieTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'Mr. Robot 3',
            'company_id' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $request = new_session($company_data);
        $request = Requests::post(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );
        self::assertNotEmpty($result, 'Entry must be in the database.');
    }

    /** @test */
    public function newEntryConflictTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'Nodame Cantabile',
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $request = new_session($company_data);
        $request = Requests::post(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']]);

        self::assertEquals(
            409,
            $request->status_code,
            'Status code should be 409.'
        );
        self::assertNotEmpty($result, 'Entry must be in the database.');
    }

    /** @test */
    public function newEntryInvalidDataTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'Mr. Robot',
            'episodes' => 37,
            'seasons' => 2,
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $request = new_session($company_data);
        $request = Requests::post(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );

        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422.'
        );
    }

    /** @test */
    public function newEntryBadRequestTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $request = new_session($company_data);
        $request = Requests::post(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body],
            '{askdaskj'
        );

        self::assertEquals(
            400,
            $request->status_code,
            'Status code should be 400.'
        );
    }

    /** @test */
    public function newEntryUnauthorisedTest(): void {
        $company_data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $request = new_session($company_data);
        $request = Requests::post(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body],
            '{askdaskj'
        );

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401.'
        );
    }
}