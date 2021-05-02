<?php

namespace Tests;

use GuzzleHttp\Client;
use Requests;
use TestClass;

include_once __DIR__.'/TestClass.php';
include_once __DIR__.'/test_utils.php';

class SessionTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function newSessionTest(): void {
        $data = [
            'username' => 'yuu',
            'password' => 'asdasdasd',
            'name' => '',
        ];

        setup_account($data);

        $request = new_session($data);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        self::assertNotEmpty($request->body, 'Should get an auth key.');
    }

    /** @test */
    public function newSessionUnauthorisedTest(): void {
        $data = [
            'username' => 'yuu',
            'password' => 'asdasdasdasd',
            'name' => '',
        ];

        setup_account($data);

        $request = new_session($data);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401.'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }
}