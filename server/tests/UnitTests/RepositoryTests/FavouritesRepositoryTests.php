<?php


namespace Tests\UnitTests\RepositoryTests;

use Repository\CategoryRepository;
use Repository\FavouritesRepository;
use Tests\TestClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__ . '/../../../repository/FavouritesRepository.php';

class FavouritesRepositoryTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function favouritesRepositoryGetTests(): void {
        $result = FavouritesRepository::getFavourites($this->conn, 6);
        self::assertNotEmpty($result, 'Must be successful.');
        self::assertEquals('Mr. Robot', $result[0]['name'], 'Name must be Mr. Robot.');
        self::assertEquals(50, $result[1]['episodes'], 'Episodes must be 50.');
    }

    /** @test */
    public function favouritesRepositoryGetSeriesTests(): void {
        $result = FavouritesRepository::getFavouriteSeries($this->conn, 6);
        self::assertNotEmpty($result, 'Must be successful.');
        self::assertEquals('Mr. Robot', $result[0]['name'], 'Name must be Mr. Robot.');
        self::assertEquals(50, $result[1]['episodes'], 'Episodes must be 50.');
        self::assertCount(4, $result, 'Given Movie must not have been returned.');
    }

    /** @test */
    public function favouritesRepositoryGetMoviesTests(): void {
        $result = FavouritesRepository::getFavouriteMovies($this->conn, 6);
        self::assertNotEmpty($result, 'Must be successful.');
        self::assertEquals('Given Movie', $result[0]['name'], 'Name must be Given Movie.');
        self::assertCount(1, $result, 'It should only return Given Movie.');
    }

    /** @test */
    public function favouritesRepositoryInsertTests(): void {
        $user_id = 9;
        $entry_id = 7;

        $result = FavouritesRepository::addFavourite($this->conn, $user_id, $entry_id);
        self::assertEquals(true, $result, 'Must be successful.');

        $result = FavouritesRepository::getFavourites($this->conn, $user_id);
        self::assertEquals(7, $result[0]['id'], 'ID must be 7.');
        self::assertEquals('Nodame Cantabile', $result[0]['name'], 'Name must be Nodame Cantabile.');
    }

    /** @test */
    public function favouritesRepositoryDeleteTests(): void {
        $user_id = 7;
        $entry_id = 8;

        $result = FavouritesRepository::removeFavourite($this->conn, $user_id, $entry_id);
        self::assertEquals(true, $result, 'Must be successful.');

        $result = FavouritesRepository::getFavourites($this->conn, $user_id);
        self::assertEmpty($result, 'Favourite must\'ve been deleted.');
    }
}