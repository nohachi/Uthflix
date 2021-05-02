<?php

namespace Tests;

use GuzzleHttp\Client;
use Requests;
use TestClass;

include_once __DIR__.'/TestClass.php';
include_once __DIR__.'/test_utils.php';

class AuthTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function expiredToken(): void {
        $request = Requests::get($this->host.'/admin/company.php', [
            'Authorization' => 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJsb2NhbGhvc3QiLCJhdWQiOiJsb2NhbGhvc3QiLCJpYXQiOjE2MTk4NzYyOTUsImV4cCI6MTYxOTg3OTg5NSwiZGF0YSI6eyJpZCI6IjE4In19.I8H1X1lSRinl7xBDc_m4-nNPeneTJyGvEup0sk583HQ',
        ]);

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );

        $body = json_decode($request->body);

        self::assertEmpty($body, 'Should return empty body.');
    }
}