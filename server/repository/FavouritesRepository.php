<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/Repository.php';
require_once __DIR__.'/UserRepository.php';
require_once __DIR__.'/../utils/utils.php';

class FavouritesRepository extends Repository {
    private const table = 'favourites';
    private const entr_table = 'entries';

    public static function getFavourite(
        DatabaseConnection $conn, array $selectors, array $return = ['*']
    ): ?array {

        return self::selectFirstQuery($conn, self::table, $selectors, $return);
    }

    public static function getFavouriteMoviesByUsername(
        DatabaseConnection $conn, string $username
    ): array {

        $user_id = UserRepository::getUserByUsername($conn, $username, ['id']);
        return self::getFavouriteMovies($conn, $user_id['id']);
    }

    public static function getFavouriteSeriesByUsername(
        DatabaseConnection $conn, string $username
    ): array {

        $user_id = UserRepository::getUserByUsername($conn, $username, ['id']);
        return self::getFavouriteSeries($conn, $user_id['id']);
    }

    public static function getFavourites(
        DatabaseConnection $conn, int $user_id
    ): array {

        $favourites = self::selectQuery($conn, self::table, ['user_id' => $user_id], ['entry_id']);

        return (array)self::selectQueryByMultipleIds($conn, self::entr_table, $favourites);
    }

    public static function getFavouriteMovies(
        DatabaseConnection $conn, int $user_id
    ): array {

        $favourites = self::getFavourites($conn, $user_id);

        $result =  array_filter($favourites, function($v) {
            return $v['episodes'] == null && $v['seasons'] == null;
        });

        return array_values($result);
    }

    public static function getFavouriteSeries(
        DatabaseConnection $conn, int $user_id
    ): array {

        $favourites = self::getFavourites($conn, $user_id);

        $result = array_filter($favourites, function($v) {
            return $v['episodes'] != null && $v['seasons'] != null;
        });

        return array_values($result);
    }

    public static function addFavourite(
        DatabaseConnection $conn, int $user_id, int $entry_id
    ): bool {

        return self::insertQuery($conn, self::table, [
            'user_id' => $user_id,
            'entry_id' => $entry_id,
        ]);
    }

    public static function removeFavourite(
        DatabaseConnection $conn, int $user_id, int $entry_id
    ): bool {

        return self::deleteQuery($conn, self::table, [
            'user_id' => $user_id,
            'entry_id' => $entry_id,
        ]);
    }
}