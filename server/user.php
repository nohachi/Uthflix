<?php

use Controllers\UserController;
use Middlewares\Auth;
use Middlewares\UserValidate;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/middlewares/Auth.php';
require_once __DIR__.'/middlewares/validators/UserValidate.php';
require_once __DIR__.'/controllers/UserController.php';
require_once __DIR__ . '/repository/UserRepository.php';

[$conn, $headers, $body] = setup();

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        post_handler($conn, $body);
        break;
    case 'GET':
        if(isset($_GET['username'])) {
            get_handler($conn);
        } else {
            get_self_handler($conn, $headers);
        }
        break;
    case 'PATCH':
        patch_handler($conn, $headers, $body);
        break;
    case 'DELETE':
        delete_handler($conn, $headers, $body);
        break;
    default:
        http_response_code(404);
}

/* Handlers */
function post_handler(DatabaseConnection $conn, ?array $body): void {
    if(empty($body)) {
        http_response_code(400);
        return;
    }

    if(!UserValidate::newUserBody($body)) {
        http_response_code(422);
        return;
    }

    UserController::newUser($conn, $body);
}

function get_handler($conn) {
    $username = $_GET['username'];
    UserController::getUser($conn, $username);
}

function patch_handler(DatabaseConnection $conn, array $headers, ?array $body): void {

    if(!$body) {
        http_response_code(400);
        return;
    }

    $auth = new Auth($conn, $headers);

    if(!$auth->isAuth()) {
        http_response_code($auth->isBanned() ? 403 : 401);
    }

    $id = $auth->getTokenId();

    if(!UserValidate::updateUserBody($body)) {
        http_response_code(422);
        return;
    }

    UserController::updateUser($conn, $id, $body);
}

function delete_handler(DatabaseConnection $conn, array $headers, ?array $body): void {

    $auth = new Auth($conn, $headers);

    if(!$auth->isAuth()) {
        http_response_code($auth->isBanned() ? 403 : 401);
        return;
    }

    $id = $auth->getTokenId();

    if(empty($body)) {
        http_response_code(400);
        return;
    }

    $password = $body['password'];

    UserController::deleteUser($conn, $id, $password);
}

function get_self_handler(DatabaseConnection $conn, array $headers): void {

    $auth = new Auth($conn, $headers);

    if(!$auth->isAuth()) {
        http_response_code($auth->isBanned() ? 403 : 401);
        return;
    }

    $id = $auth->getTokenId();

    UserController::getSelf($conn, $id);
}