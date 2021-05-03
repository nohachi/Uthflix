<?php


namespace UnitTests\RepositoryTests\UserRepositoryTests;

use Repository\UserRepository;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../RepositoryTestsClass.php';
require_once __DIR__.'/../../../../repository/UserRepository.php';

class SelectUserTests extends RepositoryTestsClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getUserByIdTest(): void {
        $select = ['username', 'name', 'role'];

        $result = UserRepository::getUserById($this->conn, 18, $select);

        self::assertNotEmpty($result, 'Should return something.');

        self::assertEquals('admin', $result['username'], 'Username should be admin.');
        self::assertArrayHasKey('role', $result, 'Role should be returned.');
        self::assertArrayNotHasKey('id', $result, 'ID should not be returned.');
        self::assertArrayNotHasKey('password', $result, 'Password should not be returned.');
        self::assertArrayNotHasKey('banned', $result, 'Banned should not be returned.');
    }

    /** @test */
    public function getUserByIdAllTest(): void {
        $result = UserRepository::getUserById($this->conn, 18);

        self::assertNotEmpty($result, 'Should return something.');

        self::assertEquals('admin', $result['username'], 'Username should be admin.');
        self::assertArrayHasKey('id', $result, 'ID should be returned.');
        self::assertArrayHasKey('role', $result, 'Role should be returned.');
        self::assertArrayHasKey('password', $result, 'Password should not be returned.');
        self::assertArrayHasKey('banned', $result, 'Banned should not be returned.');
    }

    /** @test */
    public function getUserByColumnsTest(): void {
        $select = ['id', 'username', 'name', 'role'];
        $selectors = [
            'name' => 'Admin',
            'role' => 2,
        ];

        $result = UserRepository::getUser($this->conn, $selectors, $select);

        self::assertNotEmpty($result, 'Should return something.');

        self::assertEquals('admin', $result['username'], 'Username should be admin.');
        self::assertArrayHasKey('role', $result, 'Role should be returned.');
        self::assertArrayHasKey('id', $result, 'ID should be returned.');
        self::assertArrayNotHasKey('password', $result, 'Password should not be returned.');
        self::assertArrayNotHasKey('banned', $result, 'Banned should not be returned.');
    }

    /** @test */
    public function getUserByColumnsAllTest(): void {
        $selectors = [
            'name' => 'Admin',
            'role' => 2,
        ];

        $result = UserRepository::getUser($this->conn, $selectors);

        self::assertNotEmpty($result, 'Should return something.');

        self::assertEquals('admin', $result['username'], 'Username should be admin.');
        self::assertArrayHasKey('role', $result, 'Role should be returned.');
        self::assertArrayHasKey('id', $result, 'ID should be returned.');
        self::assertArrayHasKey('password', $result, 'Password should not be returned.');
        self::assertArrayHasKey('banned', $result, 'Banned should not be returned.');
    }
}