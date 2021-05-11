<?php

namespace Controllers;

use DatabaseConnection;
use Repository\CommentRepository;

require_once __DIR__.'/../repository/CommentRepository.php';

class CommentController {
    public static function getComments(
        DatabaseConnection $conn, int $entry_id
    ): void {

        $results = CommentRepository::getCommentsByEntryId($conn, $entry_id);

        if(!$results) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }

    public static function addComment(
        DatabaseConnection $conn, array $body
    ): void {

        if(!CommentRepository::addComment($conn, $body)) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }

    public static function updateComment(
        DatabaseConnection $conn, int $comment_id, int $user_id, array $body
    ): void {

        $result = CommentRepository::getCommentById($conn, $comment_id, ['user_id']);

        if(!$result) {
            http_response_code(404);
            return;
        }

        if($result[0]['user_id'] != $user_id) {
            http_response_code(401);
            return;
        }

        if(!CommentRepository::updateCommentById($conn, $comment_id, $body)) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }

    public static function deleteComment(
        DatabaseConnection $conn, int $comment_id, int $user_id
    ): void {

        $result = CommentRepository::getCommentById($conn, $comment_id, ['user_id']);

        if(!$result) {
            http_response_code(404);
            return;
        }

        if($result[0]['user_id'] != $user_id) {
            http_response_code(401);
            return;
        }

        if(!CommentRepository::deleteCommentById($conn, $comment_id)) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }
}