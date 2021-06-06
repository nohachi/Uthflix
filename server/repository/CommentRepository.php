<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/Repository.php';
require_once __DIR__.'/EntryRepository.php';
require_once __DIR__.'/UserRepository.php';
require_once __DIR__.'/../utils/utils.php';

class CommentRepository extends Repository {
    private const table = 'comments';

    public static function getComment(
        DatabaseConnection $conn, array $selectors, array $return = ['*']
    ): array {

        return self::selectQuery($conn, self::table, $selectors, $return);
    }

    public static function getCommentById(
        DatabaseConnection $conn, int $id, array $return
    ): ?array {

        return self::getComment($conn, ['id' => $id], $return);
    }

    public static function getCommentsByEntry(
        DatabaseConnection $conn, array $selectors, ?int $episode = null
    ): array {

        $entry = EntryRepository::getEntry($conn, $selectors, ['id']);

        if($episode == null) {
            $comments = $conn->selectQuery(
                'SELECT user_id, rating, comment FROM comments WHERE entry_id = :entry_id and episode IS NULL', [
                    'entry_id' => $entry['id'],
                ]
            );
        } else {
            $comments = self::selectQuery($conn, self::table, [
                'entry_id' => $entry['id'],
                'episode' => $episode,
            ], [
                'user_id',
                'rating',
                'comment',
            ]);
        }

        foreach($comments as $k => $v) {
            $user = UserRepository::getUserById($conn, $v['user_id'], ['username']);
            unset($comments[$k]['user_id']);
            $comments[$k]['user'] = $user['username'];
        }

        return $comments;
    }

    public static function getCommentsByEntryId(
        DatabaseConnection $conn, int $id, ?int $episode = null
    ): array {

        return self::getCommentsByEntry($conn, ['id' => $id], $episode);
    }

    public static function addComment(
        DatabaseConnection $conn, array $data
    ): bool {

        return self::insertQuery($conn, self::table, $data);
    }

    public static function updateComment(
        DatabaseConnection $conn, array $selectors, array $data
    ): bool {

        return self::updateQuery($conn, self::table, $selectors, $data);
    }

    public static function updateCommentById(
        DatabaseConnection $conn, int $id, array $data
    ): bool {

        return self::updateComment($conn, ['id' => $id], $data);
    }

    public static function deleteComment(
        DatabaseConnection $conn, array $selectors
    ): bool {

        return self::deleteQuery($conn, self::table, $selectors);
    }

    public static function deleteCommentById(
        DatabaseConnection $conn, int $id
    ): bool {

        return self::deleteComment($conn, ['id' => $id]);
    }
}