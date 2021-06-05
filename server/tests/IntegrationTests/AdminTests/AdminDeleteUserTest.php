<?php

namespace Tests\IntegrationTests\AdminTests;

use Repository\UserRepository;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../utils.php';
include_once __DIR__ . '/../../../repository/UserRepository.php';

class AdminDeleteUserTestUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function deleteUserTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $username = 'rathersternway25';

        $result = UserRepository::getUser($this->conn, ['username' => $username], ['id']);
        $request = admin_delete_user($admin_data, $result['id']);
        $result = UserRepository::getUser($this->conn, ['username' => $username]);

        self::assertEquals(
            200,
            $request['code'],
            'Status code should be 200.'
        );
        self::assertEmpty($request['body'], 'Should return empty body.');
        self::assertNull($result, 'User '.$username.' must not exist.');
    }

    /** @test */
    public function deleteUserNotFoundTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = admin_delete_user($admin_data, 0);

        self::assertEquals(
            404,
            $request['code'],
            'Status code should be 404.'
        );

        self::assertEmpty($request['body'], 'Should return empty body.');
    }
}