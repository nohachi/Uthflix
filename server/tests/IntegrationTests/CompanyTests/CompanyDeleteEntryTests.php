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
include_once __DIR__ . '/../../../repository/ContributorRepository.php';

class CompanyDeleteEntryTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function deleteEntryTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $entry_id = 5;

        $request = new_session($company_data);
        $request = Requests::delete(
            $this->host.'/company/entry.php?id='.$entry_id,
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );
        self::assertEmpty($request->body, 'Body must be empty.');

        $result = EntryRepository::getEntryById($this->conn, $entry_id);
        self::assertNull($result, 'Entry must\'ve been deleted');
    }

    /** @test */
    public function deleteEntryThatUnreferencesContributorTest(): void {
        $company_data = [
            'username' => 'usa_network',
            'password' => 'asdasdasd',
        ];

        $entry_id = 1;

        $request = new_session($company_data);
        $request = Requests::delete(
            $this->host.'/company/entry.php?id='.$entry_id,
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );
        self::assertEmpty($request->body, 'Body must be empty.');

        $result = ContributorRepository::getContributorById($this->conn, 1);
        self::assertNull($result, 'Contributor must\'ve been deleted');
    }

    /** @test */
    public function deleteEntryDifferentCompanyTest(): void {
        $company_data = [
            'username' => 'usa_network',
            'password' => 'asdasdasd',
        ];

        $entry_id = 5;

        $request = new_session($company_data);
        $request = Requests::delete(
            $this->host.'/company/entry.php?id='.$entry_id,
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );
        self::assertEmpty($request->body, 'Body must be empty.');

        $result = EntryRepository::getEntryById($this->conn, $entry_id);
        self::assertNotNull($result, 'Entry must not have been deleted');
    }

    /** @test */
    public function deleteEntryNotFoundTest(): void {
        $company_data = [
            'username' => 'usa_network',
            'password' => 'asdasdasd',
        ];

        $request = new_session($company_data);
        $request = Requests::delete(
            $this->host.'/company/entry.php?id=0',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );
        self::assertEmpty($request->body, 'Body must be empty.');
    }

    /** @test */
    public function deleteEntryNoIdTest(): void {
        $company_data = [
            'username' => 'usa_network',
            'password' => 'asdasdasd',
        ];

        $request = new_session($company_data);
        $request = Requests::delete(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );
        self::assertEmpty($request->body, 'Body must be empty.');
    }
}