<?php

use Controllers\FavouritesController;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/controllers/FavouritesController.php';

[$conn, $headers, $body] = setup();

/* User middleware. */
if(
    !isset($_SESSION['id']) &&
    ($_SERVER['REQUEST_METHOD'] === 'GET' &&
    !isset($_GET['user']))
) {
    http_response_code(401);
    return;
}

$user_id = $_SESSION['id'];

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        if(isset($_GET['entry'])) {
            post_handler($conn, $user_id, $_GET['entry']);
            return;
        }
        http_response_code(400);
        break;
    case 'GET':
        if(isset($_GET['user'])) {
            get_users_favourites($conn, $_GET['user']);
        } else {
            get_handler($conn, $user_id);
        }
        break;
    case 'DELETE':
        if(isset($_GET['entry'])) {
            delete_handler($conn, $user_id, $_GET['entry']);
            return;
        }
        http_response_code(400);
        break;
    case 'OPTIONS':
        options_handler();
        break;
    default:
        http_response_code(404);
}

/* Handlers */
function post_handler(DatabaseConnection $conn, int $user_id, int $entry_id): void {
    FavouritesController::addFavourite($conn, $user_id, $entry_id);
}

function get_handler(DatabaseConnection $conn, int $user_id) {
    if(isset($_GET['type'])) {
        if(strcasecmp($_GET['type'], 'series') == 0) {
            FavouritesController::getFavouriteSeries($conn, $user_id);
        } else if(strcasecmp($_GET['type'], 'movies') == 0) {
            FavouritesController::getFavouriteMovies($conn, $user_id);
        } else {
            http_response_code(422);
        }
        return;
    }
    FavouritesController::getFavourites($conn, $user_id);
}

function get_users_favourites(DatabaseConnection $conn, string $username): void {
    if(strcasecmp($_GET['type'], 'series') == 0) {
        FavouritesController::getUsersFavouriteSeries($conn, $username);
    } else if(strcasecmp($_GET['type'], 'movies') == 0) {
        FavouritesController::getUsersFavouriteMovies($conn, $username);
    } else {
        http_response_code(422);
    }
}

function delete_handler(DatabaseConnection $conn, int $user_id, int $entry_id): void {
    FavouritesController::removeFavourite($conn, $user_id, $entry_id);
}

function options_handler(): void {
    header('Access-Control-Allow-Origin','http://localhost:3000');
    header('Access-Control-Allow-Methods','POST, GET, DELETE, OPTIONS');
    header('Access-Control-Allow-Credentials', 'true');

    header('Access-Control-Allow-Headers','Content-Type, Cookie, Set-Cookie');

    http_response_code(204);
}