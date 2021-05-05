<?php

namespace Tests\IntegrationTests\AdminTests;

use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class factory_jazzyAdminGetUserByIdTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getUserByIdTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?id=3',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $body = (array)json_decode($request->body);

        self::assertArrayHasKey('id', $body, 'Body should have id prop.');
        self::assertArrayHasKey('username', $body, 'Body should have username prop.');
        self::assertArrayHasKey('name', $body, 'Body should have name prop.');
    }

    /** @test */
    public function getUserByIdInvalidTokenTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?id=3',
            ['Authorization' => 'Bearer '.$request->body.'asd']
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );

        $body = json_decode($request->body);

        self::assertEmpty($body, 'Body should be empty.');
    }

    /** @test */
    public function getUserByIdNotFoundTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?id=0',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );

        $body = json_decode($request->body);

        self::assertEmpty($body, 'Body should be empty.');
    }
}