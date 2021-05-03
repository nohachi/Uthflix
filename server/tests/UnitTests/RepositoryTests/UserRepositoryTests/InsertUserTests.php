<?php


namespace UnitTests\RepositoryTests\UserRepositoryTests;

use Repository\UserRepository;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../RepositoryTestsClass.php';
require_once __DIR__.'/../../../../repository/UserRepository.php';

class InsertUserTests extends RepositoryTestsClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function insertUserTest(): void {
        $data = [
            'username' => 'temp_user_user',
            'password' => 'asdkasjdfklfjsd',
            'name' => 'afikjsdfsdf',
        ];

        $result = UserRepository::insertUser($this->conn, $data);

        UserRepository::deleteUser($this->conn, ['username' => $data['username']]);

        self::assertEquals(true, $result, 'Must be successful.');
    }
}