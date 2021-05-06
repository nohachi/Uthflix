<?php

namespace Tests\IntegrationTests\UserTests;

use GuzzleHttp\Exception\GuzzleException;
use Repository\UserRepository;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/UserRepository.php';

class DeleteUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function deleteUserTest(): void {
        $data = [
            'username' => 'white_fox',
            'password' => 'asdasdasd',
        ];

        $request = delete_user($data);
        $result = UserRepository::getUser($this->conn, ['username' => $data['username']]);

        self::assertEquals(
            200,
            $request['code'],
            'Status code should be 200'
        );
        self::assertEmpty($request['body'], 'Should return empty body.');
        self::assertNull($result, 'User '.$data['username'].' must not exist.');
    }

    /** @test */
    public function deleteUserInvalidPasswordTest(): void {
        $data = [
            'username' => 'triangle_stuff',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = delete_request($this->host.'/user.php',
            ['Authorization', 'Bearer '.$request->body],
            ['password' => $data['password'].'asdasdasd'],
        );

        self::assertEquals(
            401,
            $request['code'],
            'Status code should be 401'
        );
        self::assertEmpty($request['body'], 'Should return empty body.');
    }

    /** @test */
    public function deleteUserUnauthorisedTokenTest(): void {
        $token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJsb2NhbGhvc3QiLCJhdWQiOiJsb2NhbGhvc3QiLCJpYXQiOjE2MjAwNjc1ODIsImV4cCI6MTYyMDA3MTE4MiwiZGF0YSI6eyJpZCI6IjMyNDEifX0.cnPT7b7BmUf3lQW18DDTxae1Gd9-4fkzDkG5jnLZAk8';

        $request = delete_request($this->host.'/user.php',
            ['Authorization', 'Bearer '.$token],
            ['password' => 'asdasdasdasd']
        );

        self::assertEquals(
            401,
            $request['code'],
            'Status code should be 401'
        );
        self::assertEmpty($request['body']);
    }
}