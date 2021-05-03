<?php


namespace UnitTests\RepositoryTests\UserRepositoryTests;

use Repository\UserRepository;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../RepositoryTestsClass.php';
require_once __DIR__.'/../../../../repository/UserRepository.php';

class UpdateUserTests extends RepositoryTestsClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function insertUserTest(): void {
        $data = [
            'username' => 'temp_user_user_2',
            'password' => 'asdkasjdfklfjsd',
            'name' => 'afikjsdfsdf',
        ];

        UserRepository::insertUser($this->conn, $data);

        $result = UserRepository::updateUser($this->conn, [
            'username' => $data['username']
        ], [
                'name' => 'Anna',
                'role' => 2,
            ],
        );

        self::assertEquals(true, $result, 'Must be successful.');

        $result = UserRepository::getUserByUsername($this->conn,
            'temp_user_user_2',
            ['id']
        );

        UserRepository::deleteUser($this->conn, ['username' => $data['username']]);

        self::assertArrayHasKey('id', $result, 'Must have ID key.');
        self::assertArrayNotHasKey('role', $result, 'Must not have role key.');
    }
}