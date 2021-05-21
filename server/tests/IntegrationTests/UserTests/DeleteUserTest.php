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
            ['Cookie', $request],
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
        $token = 'PHPSESSID=eyJ0eXAiOiJnLZAk8';

        $request = delete_request($this->host.'/user.php',
            ['Cookie', $token],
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