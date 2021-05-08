<?php

namespace Tests\IntegrationTests\UserTests;

use GuzzleHttp\Exception\GuzzleException;
use Repository\FavouritesRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/FavouritesRepository.php';

class FavouritesTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function addFavouriteTest(): void {
        $data = [
            'username' => 'coffeehouse',
            'password' => 'asdasdasd',
        ];

        $user_id = 3;
        $entry_id = 1;

        $request = new_session($data);
        $request = Requests::post(
            $this->host.'/favourites.php?entry='.$entry_id,
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $result = FavouritesRepository::getFavourites($this->conn, $user_id);
        self::assertCount(1, $result, 'Favourite must be in the database.');
        self::assertEquals('Mr. Robot', $result[0]['name'], 'Favourite must be Mr. Robot.');
    }

    /** @test */
    public function removeFavouriteTest(): void {
        $data = [
            'username' => 'factory_jazzy',
            'password' => 'asdasdasd',
        ];

        $user_id = 7;
        $entry_id = 8;

        $request = new_session($data);
        $request = Requests::delete(
            $this->host.'/favourites.php?entry='.$entry_id,
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $result = FavouritesRepository::getFavourites($this->conn, $user_id);
        self::assertCount(0, $result, 'User should not have any favourites.');
    }

    /** @test */
    public function getFavouritesTest(): void {
        $data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/favourites.php',
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);

        self::assertEquals('Mr. Robot', $body[0]['name'], 'Name must be Mr. Robot.');
        self::assertEquals(50, $body[1]['episodes'], 'Episodes must be 50.');
        self::assertCount(5, $body, 'Given Movie must not have been returned.');
    }

    /** @test */
    public function getFavouriteMoviesTest(): void {
        $data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $user_id = 7;

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/favourites.php?type=movies',
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);

        self::assertEquals('Given Movie', $body[0]['name'], 'Name must be Given Movie.');
        self::assertCount(1, $body, 'It should only return Given Movie.');
    }

    /** @test */
    public function getFavouriteSeriesTest(): void {
        $data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $user_id = 7;

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/favourites.php?type=series',
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);

        self::assertEquals('Mr. Robot', $body[0]['name'], 'Name must be Mr. Robot.');
        self::assertEquals(50, $body[1]['episodes'], 'Episodes must be 50.');
        self::assertCount(4, $body, 'Given Movie must not have been returned.');
    }

    /** @test */
    public function getFavouritesInvalidTypeTest(): void {
        $data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/favourites.php?type=sdjklfghsdjkfhsdfe',
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422'
        );
    }

    /** @test */
    public function getFavouritesUnauthorisedTest(): void {
        $data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/favourites.php',
            ['Authorization' => 'Bearer '.$request->body.'aksjdlaksd']
        );
        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401'
        );
    }
}