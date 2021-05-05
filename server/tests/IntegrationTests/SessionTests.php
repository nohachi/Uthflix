<?php

namespace Tests\IntegrationTests;

use Tests\TestClass;

include_once __DIR__ . '/../TestClass.php';
include_once __DIR__ . '/test_utils.php';

class SessionTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function newSessionTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        self::assertEquals(
            201,
            $request->status_code,
            'Status code should be 201.'
        );
        self::assertNotEmpty($request->body, 'Should get an auth key.');
    }

    /** @test */
    public function newSessionUnauthorisedTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasdasd',
        ];

        $request = new_session($data);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401.'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function newSessionBannedTest(): void {
        $data = $data = [
            'username' => 'zealyzealyzealy',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        self::assertEquals(
            403,
            $request->status_code,
            'Status code should be 403.'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }
}