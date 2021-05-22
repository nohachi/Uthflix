<?php

namespace Controllers;

use DatabaseConnection;
use Repository\CommentRepository;
use Repository\EntryRepository;
use Repository\UserRepository;

require_once __DIR__.'/../repository/CommentRepository.php';

class CommentController {
    public static function getComments(
        DatabaseConnection $conn, int $entry_id, ?int $episode, ?int $user_id
    ): void {

        if($episode === null) {
            $result = $conn->selectQuery('
                SELECT * FROM comments 
                WHERE entry_id = :entry_id AND episode IS NULL;
                ', [
                'entry_id' => $entry_id
            ]);
        } else {
            $result = CommentRepository::getComment($conn, [
                'entry_id' => $entry_id,
                'episode' => $episode
            ]);
        }

        foreach($result as $k => $v) {
            $user = UserRepository::getUserById($conn, $v['user_id'], ['id', 'username']);
            unset($result[$k]['user_id']);
            $result[$k]['user'] = $user;
            $result[$k]['you'] = $result[$k]['user']['id'] == $user_id;
        }

        echo json_encode($result);
    }

    public static function getOwnComments(
        DatabaseConnection $conn, int $user_id, bool $you
    ): void {

        $result = CommentRepository::getComment(
            $conn,
            ['user_id' => $user_id],
            ['id', 'entry_id', 'episode', 'rating', 'comment']
        );

        foreach($result as $k => $v) {
            $entry = EntryRepository::getEntryById($conn, $v['entry_id'], ['id', 'name']);
            unset($result[$k]['entry_id']);
            $result[$k]['entry'] = $entry;
            $result[$k]['you'] = $you;
        }

        echo json_encode($result);
    }

    public static function addComment(
        DatabaseConnection $conn, array $body
    ): void {

        if(CommentRepository::getComment($conn, [
            'user_id' => $body['user_id'],
            'episode' => $body['episode'],
            'entry_id' => $body['entry_id'],
        ])) {
            http_response_code(409);
            return;
        }

        if(!CommentRepository::addComment($conn, $body)) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }

    public static function updateComment(
        DatabaseConnection $conn, int $comment_id, int $user_id, array $body
    ): void {

        $new_body = [
            'episode' => $body['episode'],
            'rating' => $body['rating'],
            'comment' => $body['comment'],
        ];


        $result = CommentRepository::getCommentById($conn, $comment_id, ['user_id']);

        if(!$result) {
            http_response_code(404);
            return;
        }

        if($result[0]['user_id'] != $user_id) {
            http_response_code(401);
            return;
        }

        if(!CommentRepository::updateCommentById($conn, $comment_id, $new_body)) {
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