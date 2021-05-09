<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/Repository.php';
require_once __DIR__.'/EntryRepository.php';
require_once __DIR__.'/UserRepository.php';
require_once __DIR__.'/../utils.php';

class CommentRepository extends Repository {
    private const table = 'comments';

    public static function getCommentsByEntry(
        DatabaseConnection $conn, array $selectors, ?int $episode = null
    ): ?array {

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
    ): ?array {

        return self::getCommentsByEntry($conn, ['id' => $id], $episode);
    }
}