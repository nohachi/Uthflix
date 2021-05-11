<?php


namespace Tests\UnitTests\ValidateTests\CommentValidateTests;

use Middlewares\CommentValidate;
use Tests\TestClass;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__.'/../../../TestClass.php';
require_once __DIR__.'/../../../../middlewares/validators/CommentValidate.php';

class UpdateCommentValidateTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function updateCommentValidateTests(): void {
        $comment = [
            'rating' => 3.7,
            'comment' => 'Test comment.'
        ];

        self::assertTrue(CommentValidate::updateComment($comment), 'Must be valid');
    }

    /** @test */
    public function updateCommentValidateInvalidTests(): void {
        $comment = [
            'rating' => 3.7
        ];

        self::assertFalse(CommentValidate::updateComment($comment), 'Must not be valid');
    }
}