<?php

use Controllers\CommentController;
use Middlewares\CommentValidate;
use Repository\UserRepository;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/controllers/CommentController.php';
require_once __DIR__.'/middlewares/validators/CommentValidate.php';

[$conn, $headers, $body] = setup();

/* User middleware. */
if(
    !isset($_SESSION['id']) &&
    !isset($_GET['entry']) &&
    $_SERVER['REQUEST_METHOD'] !== 'OPTIONS' &&
    ($_SERVER['REQUEST_METHOD'] !== 'GET' && (isset($_GET['entry']) || isset($_GET['username'])))
) {
    http_response_code(401);
    return;
}

$user_id = $_SESSION['id'] ?? null;

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        post_handler($conn, $user_id, $body);
        break;
    case 'GET':
        if(isset($_GET['entry'])) {
            $episode = $_GET['episode'] ?? null;
            get_handler($conn, $_GET['entry'], $episode, $user_id);
        } else if(isset($_GET['username'])) {
            $id = UserRepository::getUser($conn, ['username' => $_GET['username']], ['id'])['id'];
            get_own_handler($conn, $id, false);
        } else {
            get_own_handler($conn, $user_id, true);
        }
        return;
    case 'PATCH':
        if(isset($_GET['comment'])) {
            patch_handler($conn, $_GET['comment'], $user_id, $body);
        }
        break;
    case 'DELETE':
        if(isset($_GET['comment'])) {
            delete_handler($conn, $user_id, $_GET['comment']);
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
function post_handler(DatabaseConnection $conn, int $user_id, array $body): void {

    $body['user_id'] = $user_id;

    if(!CommentValidate::newComment($body)) {
        http_response_code(422);
        return;
    }

    CommentController::addComment($conn, $body);
}

function get_handler(
    DatabaseConnection $conn,
    int $entry_id,
    ?int $episode,
    ?int $user_id
): void {

    CommentController::getComments($conn, $entry_id, $episode, $user_id);
}

function get_own_handler(DatabaseConnection $conn, ?int $user_id, bool $you): void {

    if(!$user_id) {
        http_response_code(401);
        return;
    }

    CommentController::getOwnComments($conn, $user_id, $you);
}

function patch_handler(
    DatabaseConnection $conn, int $comment_id, int $user_id, array $body
): void {

    if(!CommentValidate::updateComment($body)) {
        http_response_code(422);
        return;
    }

    CommentController::updateComment($conn, $comment_id, $user_id, $body);
}

function delete_handler(
    DatabaseConnection $conn,
    int $user_id,
    int $comment_id
): void {

    CommentController::deleteComment($conn, $comment_id, $user_id);
}

function options_handler(): void {
    header('Access-Control-Allow-Origin','http://localhost:3000');
    header('Access-Control-Allow-Credentials', 'true');
    header('Access-Control-Allow-Methods: POST, GET, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Cookie, Set-Cookie');
    http_response_code(204);
}