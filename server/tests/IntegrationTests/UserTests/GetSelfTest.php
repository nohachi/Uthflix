<?php

namespace Tests\IntegrationTests\UserTests;

use Requests;
use Tests\IntegrationTests\TestClass;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class GetSelfTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getSelfTest(): void {
        $data = [
            'username' => 'yuu',
            'password' => 'asdasdasd',
            'name' => '',
        ];

        setup_account($data);
        $request = new_session($data);

        $request = Requests::get($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = (array)json_decode($request->body);

        self::assertEquals('yuu', $body['username'], 'Should be yuu.');
        self::assertArrayHasKey('name', $body, 'Name must exist.');
        self::assertArrayHasKey('role', $body, 'Role must exist.');

        self::assertArrayNotHasKey('id', $body, 'ID must exist.');
        self::assertArrayNotHasKey('password', $body, 'Password must not exist.');
        self::assertArrayNotHasKey('0', $body, '0 index must not exist.');
        self::assertArrayNotHasKey('1', $body, '1 index must not exist.');
        self::assertArrayNotHasKey('2', $body, '2 index must not exist.');
        self::assertArrayNotHasKey('3', $body, '3 index must not exist.');
    }

    /** @test */
    public function getSelfAsCompany(): void {
        $data = [
            'username' => 'yui',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = (array)json_decode($request->body);

        self::assertEquals('yui', $body['username'], 'Username must be yui.');
        self::assertEquals('Kyoto Animation', $body['name'], 'Name must be Kyoto Animation');
        self::assertEquals('1', $body['role'], 'Role must be company.');
    }

    /** @test */
    public function getSelfUserNotFound(): void {
        $data = [
            'username' => 'temp_user_9991',
            'password' => 'asdasdasd',
        ];

        $request = setup_account($data);

        delete_user($data);

        $request = Requests::get($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ]);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function getSelfUnauthorised(): void {
        $data = [
            'username' => 'temp_user_9_9_9',
            'password' => 'asdasdasd',
        ];

        $request = setup_account($data);

        $request = Requests::get($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body.'asd',
        ]);

        delete_user($data);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }
}