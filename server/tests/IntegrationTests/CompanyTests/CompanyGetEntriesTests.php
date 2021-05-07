<?php

namespace Tests\IntegrationTests\AdminTests;

use Repository\EntryRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__.'/../../../utils.php';
include_once __DIR__ . '/../../../repository/EntryRepository.php';

class CompanyGetEntriesTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getEntriesTest(): void {
        $company_data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $request = new_session($company_data);
        $request = Requests::get(
            $this->host.'/company/entry.php',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $body = json_decode($request->body, true);

        self::assertEquals('K-On!', $body[0]['name'], 'Must be K-On!.');
        self::assertEquals('Music', $body[0]['categories'][0]['name'], 'Must be Music.');
        self::assertEquals('Paul A. Auten', $body[0]['contributors'][0]['name'], 'Must be Paul A. Auten.');
    }
}