<?php

namespace Tests\IntegrationTests\UserTests;

use GuzzleHttp\Exception\GuzzleException;
use Tests\IntegrationTests\TestClass;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class DeleteUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function deleteUserTest(): void {
        $data = [
            'username' => 'temp_user_9ss912',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        setup_account($data);

        $request = delete_user($data);

        self::assertEquals(
            200,
            $request['code'],
            'Status code should be 200'
        );

        self::assertEquals('', $request['body'], 'Should return empty body.');
    }

    /** @test */
    public function deleteUserInvalidPasswordTest(): void {
        $data = [
            'username' => 'temp_user_000_000',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $request = setup_account($data);

        $request = delete_request($this->host.'/user.php',
            ['Authorization', 'Bearer '.$request->body],
            ['password' => 'asdasdasdasd']
        );

        delete_user($data);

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