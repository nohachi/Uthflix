<?php

namespace Tests\IntegrationTests\AdminTests;

use Repository\CommentRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/CommentRepository.php';

class CommentTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function postCommentTest(): void {
        $user = [
            'username' => 'lateen',
            'password' => 'asdasdasd',
        ];

        $comment = [
            'entry_id' => 4,
            'episode' => 3,
            'rating' => 7.25,
            'comment' => 'Very nice!',
        ];

        $request = new_session($user);

        $request = Requests::post(
            $this->host.'/comment.php',
            ['Authorization' => 'Bearer '.$request->body], json_encode($comment)
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $result = CommentRepository::getCommentsByEntryId($this->conn, $comment['entry_id'], $comment['episode']);
        self::assertCount(1, $result, 'Comment must exist in the database.');
        self::assertEquals($comment['rating'], $result[0]['rating'], 'Must be '.$comment['rating'].'.');
    }

    /** @test */
    public function updateCommentTest(): void {
        $user = [
            'username' => 'coffeehouse',
            'password' => 'asdasdasd',
        ];

        $comment = [
            'rating' => 7.25,
            'comment' => 'Very nice!',
        ];

        $comment_id = 1;

        $request = new_session($user);

        $request = Requests::patch(
            $this->host.'/comment.php?comment='.$comment_id,
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($comment),
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $result = CommentRepository::getCommentsByEntryId($this->conn, 8);

        self::assertCount(1, $result, 'Comment must exist in the database.');
        self::assertEquals($comment['rating'], $result[0]['rating'], 'Must be '.$comment['rating'].'.');
    }

    /** @test */
    public function deleteCommentTest(): void {
        $user = [
            'username' => 'coffeehouse',
            'password' => 'asdasdasd',
        ];

        $comment_id = 1;

        $request = new_session($user);

        $request = Requests::delete(
            $this->host.'/comment.php?comment='.$comment_id,
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $result = CommentRepository::getCommentsByEntryId($this->conn, $comment_id);
        self::assertCount(0, $result, 'Comment must not exist in the database.');
    }
}