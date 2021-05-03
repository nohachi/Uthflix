<?php

namespace Tests;

use GuzzleHttp\Client;
use Requests;
use TestClass;
use Webmozart\Assert\Assert;
use function PHPUnit\Framework\assertEquals;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class AdminGetUsersByRoleTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getUsersByRoleTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?role=1',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $body = json_decode($request->body);

        self::assertIsArray($body, 'Should return a list.');
        self::assertArrayHasKey('id', (array)$body[0], 'Company object should have id prop.');
        self::assertArrayHasKey('username', (array)$body[0], 'Company object should have username prop.');
        self::assertArrayHasKey('name', (array)$body[0], 'Company object should have name prop.');
    }

    /** @test */
    public function getUsersByRoleInvalidTokenTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
            'name' => 'Admin',
        ];

        setup_account($data);

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?role=1',
            ['Authorization' => 'Bearer '.$request->body.'asd']
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );

        $body = json_decode($request->body);

        self::assertEmpty($body, 'Should return empty body.');
    }
}