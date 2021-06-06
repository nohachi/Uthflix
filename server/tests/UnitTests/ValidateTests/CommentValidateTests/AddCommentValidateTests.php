<?php


namespace Tests\UnitTests\ValidateTests\CommentValidateTests;

use Middlewares\CommentValidate;
use Tests\TestClass;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../../../TestClass.php';
require_once __DIR__.'/../../../../middlewares/validators/CommentValidate.php';

class AddCommentValidateTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function addCommentValidateTests(): void {
        $comment = [
            'entry_id' => 5,
            'user_id' => 7,
            'episode' => 2,
            'rating' => 3.7,
            'comment' => 'Test comment.',
        ];

        self::assertTrue(CommentValidate::newComment($comment), 'Must be valid');
    }

    /** @test */
    public function addCommentValidateNoCommentTests(): void {
        $comment = [
            'entry_id' => 5,
            'user_id' => 7,
            'episode' => 2,
            'rating' => 3.7,
        ];

        self::assertTrue(CommentValidate::newComment($comment), 'Must be valid');
    }

    /** @test */
    public function addCommentValidateNoEpisodeTests(): void {
        $comment = [
            'entry_id' => 5,
            'user_id' => 7,
            'rating' => 3.7,
            'comment' => 'Test comment.',
        ];

        self::assertTrue(CommentValidate::newComment($comment), 'Must be valid');
    }

    /** @test */
    public function addCommentValidateNoRatingNorCommentTests(): void {
        $comment = [
            'entry_id' => 5,
            'user_id' => 7,
        ];

        self::assertFalse(CommentValidate::newComment($comment), 'Must not be valid');
    }
}