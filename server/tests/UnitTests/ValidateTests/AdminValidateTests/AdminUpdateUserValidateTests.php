<?php


namespace Tests\UnitTests\ValidateTests\AdminValidateTests;

use Middlewares\AdminValidate;
use Repository\UserRepository;
use Tests\TestClass;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../../../TestClass.php';
require_once __DIR__.'/../../../../middlewares/validators/AdminValidate.php';
require_once __DIR__.'/../../../../repository/UserRepository.php';

class AdminValidateTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function adminUpdateUserDataValidatorTest(): void {
        $data = [
            'username' => 'temp_user_user',
            'password' => 'asdkasjdfklfjsd',
            'name' => 'afikjsdfsdf',
            'role' => 0,
            'banned' => false,
        ];

        $result = AdminValidate::updateUserData($data);

        self::assertEquals(true, $result, 'Must be valid.');
    }

    /** @test */
    public function adminUpdateUserDataValidatorNoPasswordTest(): void {
        $data = [
            'username' => 'temp_user_user2221312',
            'name' => 'afikjsdfsdf',
            'role' => 0,
            'banned' => true,
        ];

        $result = AdminValidate::updateUserData($data);

        self::assertEquals(true, $result, 'Must be valid.');
    }

    /** @test */
    public function adminUpdateUserDataValidatorInvalidRoleTest(): void {
        $data = [
            'username' => 'temp_user_user2221312',
            'password' => 'asdkasjdfklfjsd',
            'name' => 'afikjsdfsdf',
            'role' => 8,
        ];

        $user_data = [
            'username' => 'temp_user_user2221312',
            'password' => 'asdkasjdfklfjsd',
            'name' => 'afikjsdfsdf',
        ];

        UserRepository::insertUser($this->conn, $user_data);

        $result = AdminValidate::updateUserData($data);

        UserRepository::deleteUser($this->conn, ['username' => $user_data['username']]);

        self::assertEquals(false, $result, 'Must not be valid.');
    }

    /** @test */
    public function adminUpdateUserDataValidatorNoNameTest(): void {
        $data = [
            'username' => 'temp_uasddas2222ser_user',
            'password' => 'asdkasjdfklfjsd',
            'role' => 0,
            'banned' => false,
        ];

        $result = AdminValidate::updateUserData($data);

        self::assertEquals(false, $result, 'Must not be valid.');
    }

    /** @test */
    public function adminUpdateUserDataValidatorNoUsernameTest(): void {
        $data = [
            'name' => 'name',
            'password' => 'asdkasjdfklfjsd',
            'role' => 0,
            'banned' => false,
        ];

        $result = AdminValidate::updateUserData($data);

        self::assertEquals(false, $result, 'Must not be valid.');
    }

    /** @test */
    public function adminUpdateUserDataValidatorOnlyUsernameTest(): void {
        $data = [
            'username' => 'temp_u13213143',
        ];

        $result = AdminValidate::updateUserData($data);

        self::assertEquals(false, $result, 'Must not be valid.');
    }

    /** @test */
    public function adminUpdateUserDataValidatorNoRoleTest(): void {
        $data = [
            'username' => 'temp_us3213143',
            'password' => 'asdkasjdfklfjsd',
            'name' => 'afikjsdfsdf',
            'banned' => false,
        ];

        $result = AdminValidate::updateUserData($data);

        self::assertEquals(false, $result, 'Must not be valid.');
    }

    /** @test */
    public function adminUpdateUserDataValidatorEmptyBodyTest(): void {
        $data = [];

        $result = AdminValidate::updateUserData($data);

        self::assertEquals(false, $result, 'Must not be valid.');
    }
}