<?php

use Controllers\FavouritesController;
use Middlewares\RoleAuth;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/middlewares/RoleAuth.php';
require_once __DIR__.'/controllers/FavouritesController.php';

[$conn, $headers, $body] = setup();

/* User middleware. */
$roleAuth = new RoleAuth($conn, $headers);

if(!$roleAuth->isAuth()) {
    http_response_code(401);
    return;
}

$user_id = $roleAuth->getTokenId();

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        if(isset($_GET['entry'])) {
            post_handler($conn, $user_id, $_GET['entry']);
            return;
        }
        http_response_code(400);
        break;
    case 'GET':
        get_handler($conn, $user_id);
        break;
    case 'DELETE':
        if(isset($_GET['entry'])) {
            delete_handler($conn, $user_id, $_GET['entry']);
            return;
        }
        http_response_code(400);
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

function delete_handler(DatabaseConnection $conn, int $user_id, int $entry_id): void {
    FavouritesController::removeFavourite($conn, $user_id, $entry_id);
}