<?php

namespace Controllers;

use DatabaseConnection;
use Repository\FavouritesRepository;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../classes/JwtHandler.php';
require_once __DIR__.'/../repository/FavouritesRepository.php';

class FavouritesController {
    public static function getFavourites(DatabaseConnection $conn, $user_id): void {
        $result = FavouritesRepository::getFavourites($conn, $user_id);

        echo json_encode($result);
    }

    public static function getFavouriteSeries(DatabaseConnection $conn, $user_id): void {
        $result = FavouritesRepository::getFavouriteSeries($conn, $user_id);
        echo json_encode($result);
    }

    public static function getFavouriteMovies(DatabaseConnection $conn, $user_id): void {
        $result = FavouritesRepository::getFavouriteMovies($conn, $user_id);
        echo json_encode($result);
    }

    public static function addFavourite(DatabaseConnection $conn, $user_id, $entry_id): void {
        $result = FavouritesRepository::addFavourite($conn, $user_id, $entry_id);
        echo json_encode($result);
    }

    public static function removeFavourite(DatabaseConnection $conn, $user_id, $entry_id): void {

        $result = FavouritesRepository::removeFavourite($conn, $user_id, $entry_id);

        if(!$result) {
            http_response_code(404);
        }
        echo json_encode($result);

    }
}