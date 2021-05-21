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
    case 'DELETE':
        delete_handler();
        break;
    default:
        http_response_code(404);
}

function post_handler(DatabaseConnection $conn, ?array $body): void {
    SessionController::newSession($conn, $body);
}


function delete_handler(): void {
    session_destroy();
}