<?php

use Controllers\SessionController;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/controllers/SessionController.php';

[$conn, $headers, $body] = setup();

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        post_handler($conn, $body);
        break;
    case 'GET':
        get_handler();
        break;
    case 'DELETE':
        delete_handler();
        break;
    case 'OPTIONS':
        options_handler();
        break;
    default:
        http_response_code(404);
}

function post_handler(DatabaseConnection $conn, ?array $body): void {
    SessionController::newSession($conn, $body);
}

function get_handler(): void {
    if(!isset($_SESSION['id'])) {
        http_response_code(401);
        return;
    }
    http_response_code(204);
}

function delete_handler(): void {
    session_destroy();
}

function options_handler(): void {
    header('Access-Control-Allow-Origin','http://localhost:3000');
    header('Access-Control-Allow-Methods','POST, GET, DELETE, OPTIONS');
    header('Access-Control-Allow-Credentials', 'true');

    header('Access-Control-Allow-Headers','Content-Type, Cookie, Set-Cookie');

    http_response_code(204);
}