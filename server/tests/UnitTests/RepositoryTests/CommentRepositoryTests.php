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

    /** @test */
    public function addCommentTest(): void {

        $comment = [
            'entry_id' => 5,
            'user_id' => 7,
            'episode' => 2,
            'rating' => 3.7,
            'comment' => 'Test comment.'
        ];

        $result = CommentRepository::addComment($this->conn, $comment);
        self::assertNotEmpty($result, 'Must be successful.');

        $result = CommentRepository::getCommentsByEntryId($this->conn, $comment['entry_id'], $comment['episode']);
        self::assertCount(1, $result, 'Comment must exist in the database.');
    }

    /** @test */
    public function updateCommentByIdTest(): void {

        $comment = [
            'rating' => 3.7,
            'comment' => 'Test comment.'
        ];

        $comment_id = 1;
        $entry_id = 8;

        $result = CommentRepository::updateCommentById($this->conn, $comment_id, $comment);
        self::assertNotEmpty($result, 'Must be successful.');

        $result = CommentRepository::getCommentsByEntryId($this->conn, $entry_id);

        self::assertEquals(3.7, $result[0]['rating'], 'Rating must\'ve been updated.');
    }

    /** @test */
    public function deleteCommentByIdTest(): void {

        $comment_id = 1;
        $entry_id = 8;

        $result = CommentRepository::deleteCommentById($this->conn, $comment_id);
        self::assertNotEmpty($result, 'Must be successful.');

        $result = CommentRepository::getCommentsByEntryId($this->conn, $entry_id);
        self::assertEmpty($result, 'Entry must not have any comments anymore.');
    }
}