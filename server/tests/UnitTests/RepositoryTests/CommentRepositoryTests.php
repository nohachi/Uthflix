<?php


namespace Tests\UnitTests\RepositoryTests;

use Repository\CommentRepository;
use Tests\TestClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__ . '/../../../repository/CommentRepository.php';

class CommentRepositoryTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getCommentsByEntryAndEpisodeTest(): void {

        $result = CommentRepository::getCommentsByEntryId($this->conn, 2, 11);
        self::assertNotEmpty($result, 'Must be successful.');
        self::assertEquals('_zabra', $result[0]['user'], 'First comment must be _zabra.');
    }

    /** @test */
    public function getCommentsByMovieEntryTest(): void {

        $result = CommentRepository::getCommentsByEntryId($this->conn, 8);
        self::assertNotEmpty($result, 'Must be successful.');
        self::assertEquals('coffeehouse', $result[0]['user'], 'First comment must be coffeehouse.');
    }
}