<?php


namespace Tests\UnitTests\RepositoryTests;

use Repository\UserRepository;
use Tests\TestClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__ . '/../../../repository/UserRepository.php';

class UserRepositoryTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function insertUserTest(): void {
        $data = [
            'username' => 'new_user',
            'password' => 'password',
            'name' => 'Anna',
        ];

        $result = UserRepository::insertUser($this->conn, $data);
        self::assertTrue($result, 'Must be successful.');

        $result = UserRepository::getUser($this->conn, ['username' => $data['username']]);
        self::assertNotEmpty($result, 'User must exist in the database.');
    }

    /** @test */
    public function deleteUserTest(): void {
        $data = [
            'username' => '_zabra',
        ];

        $result = UserRepository::deleteUser($this->conn, ['username' => $data['username']]);
        self::assertEquals(true, $result, 'Must be successful.');

        $result = UserRepository::getUser($this->conn, $data);
        self::assertNull($result, 'User must not exist in the database.');
    }

    /** @test */
    public function updateUserTest(): void {
        $old_username = 'triangle_stuff';
        $data = [
            'username' => $old_username.'_new',
            'password' => 'new_password',
            'name' => 'Anna',
        ];

        $result = UserRepository::updateUser($this->conn,
            ['username' => $old_username],
            $data
        );
        self::assertEquals(true, $result, 'Must be successful.');

        $result = UserRepository::getUser($this->conn, ['username' => $data['username']]);
        self::assertEquals($data['password'], $result['password'], 'User\'s password must be updated.');
    }
}