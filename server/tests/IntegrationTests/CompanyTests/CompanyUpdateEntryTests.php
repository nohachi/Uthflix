<?php

namespace Tests\IntegrationTests\AdminTests;

use Repository\ContributorRepository;
use Repository\EntryRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__.'/../../../utils.php';
include_once __DIR__ . '/../../../repository/EntryRepository.php';

class CompanyUpdateEntryTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function updateEntryTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'K-On! 2',
            'duration' => 99,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $result = EntryRepository::getEntry($this->conn, ['name' => 'K-On!'], ['id']);

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );
        self::assertNotEmpty($result, 'Entry must\'ve been updated in the database.');
        self::assertEquals($entry['release_year'], $result['release_year'], 'Release year must\'ve been updated.');
    }

    /** @test */
    public function updateEntrySameNameWithBeforeTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'K-On!',
            'duration' => 99,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $result = EntryRepository::getEntry($this->conn, ['name' => 'K-On!'], ['id']);

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );
        self::assertNotEmpty($result, 'Entry must\'ve been updated in the database.');
        self::assertEquals($entry['release_year'], $result['release_year'], 'Release year must\'ve been updated.');
    }

    /** @test */
    public function updateEntryAddAndRemoveContributorsTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'K-On! 2',
            'duration' => 99,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [],
            'new_contributors' => [
                [
                    'name' => 'New Contributor',
                    'type' => 1,
                ],
            ]
        ];

        $entry_id = 5;

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id='.$entry_id,
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $result = EntryRepository::getEntry($this->conn, ['name' => $entry['name']]);
        self::assertNotEmpty($result, 'Entry must\'ve been updated in the database.');
        self::assertEquals($entry['release_year'], $result['release_year'], 'Release year must\'ve been updated.');

        $result = ContributorRepository::getContributor($this->conn, ['name' => 'New Contributor'], ['id']);
        self::assertNotNull($result, 'New Contributor must be in the database.');

        $result = EntryRepository::getEntrysContributors($this->conn, $entry_id);
        self::assertEquals($entry['new_contributors'][0]['name'], $result[0]['name'], 'Last contributor must be the new one.');
    }

    /**  @test */
    public function updateEntryRemoveNonReferencedContributorsTest(): void {
        $company_data = [
            'username' => 'usa_network',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'Mr. Robot',
            'duration' => 99,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [],
        ];

        $entry_id = 1;

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id='.$entry_id,
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $result = ContributorRepository::getContributor($this->conn, ['name' => 'Sam Esmail'], ['id']);
        self::assertNull($result, 'Sam Esmail must not exist in the database anymore.');
    }

    /** @test */
    public function updateEntryMovieTest(): void {
        $company_data = [
            'username' => 'lerche',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'Given',
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $result = EntryRepository::getEntry($this->conn, ['name' => 'Given Movie'], ['id']);

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id='.$result['id'],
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
    public function updateEntryConflictTest(): void {
        $company_data = [
            'username' => 'lerche',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'K-On!',
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $result = EntryRepository::getEntry($this->conn, ['name' => 'Given Movie'], ['id']);

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        $result = EntryRepository::getEntryById($this->conn, $result['id'], ['name']);

        self::assertEquals(
            409,
            $request->status_code,
            'Status code should be 409.'
        );
        self::assertNotEquals($entry['name'], $result['name'], 'Entry not must not have been updated in the database.');
    }

    /** @test */
    public function newEntryUnauthorisedDataTest(): void {
        $company_data = [
            'username' => 'lerche',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'K-On! 2',
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $result = EntryRepository::getEntry($this->conn, ['name' => 'K-On!'], ['id']);

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($entry)
        );
        $result = EntryRepository::getEntryById($this->conn, $result['id'], ['name']);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401.'
        );
        self::assertNotEquals($entry['name'], $result['name'], 'Entry not must not have been updated in the database.');
    }

    /** @test */
    public function newEntryNotFoundDataTest(): void {
        $company_data = [
            'username' => 'lerche',
            'password' => 'asdasdasd',
        ];

        $entry = [
            'name' => 'K-On! 2',
            'duration' => 23,
            'description' => 'Description sample.',
            'release_year' => 2011,
            'categories' => [1, 2, 7, 9],
            'contributors' => [3, 7, 8, 2, 5],
        ];

        $request = new_session($company_data);
        $request = Requests::patch(
            $this->host.'/company/entry.php?id=0',
            ['Authorization' => 'Bearer ' . $request->body],
            json_encode($entry)
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );
    }
}