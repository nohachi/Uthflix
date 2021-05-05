<?php

namespace Tests\IntegrationTests\UserTests;

use Repository\UserRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class GetSelfTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getSelfTest(): void {
        $data = [
            'username' => 'jc_staff',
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

        self::assertEquals($data['username'], $body['username'], 'Should be '.$data['username'].'.');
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
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
            'name' => 'Kyoto Animation',
            'role' => 1,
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

        self::assertEquals($data['username'], $body['username'], 'Username must be '.$data['username'].'.');
        self::assertEquals($data['name'], $body['name'], 'Name must be '.$data['name'].'.');
        self::assertEquals($data['role'], $body['role'], 'Role must be '.$data['role'].'.');
    }

    /** @test */
    public function getSelfUserNotFound(): void {
        $data = [
            'username' => 'factory_jazzy',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        UserRepository::deleteUser($this->conn, ['username' => $data['username']]);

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
            'username' => 'usa_network',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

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