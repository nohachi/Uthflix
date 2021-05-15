<?php

use Controllers\NotificationsController;
use Middlewares\RoleAuth;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/middlewares/RoleAuth.php';
require_once __DIR__.'/controllers/NotificationsController.php';

[$conn, $headers, $body] = setup();

/* User middleware. */
$auth = new RoleAuth($conn, $headers);

if(!$auth->isAuth()) {
    http_response_code(401);
    return;
}

$user_id = $auth->getTokenId();

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        get_handler($conn, $user_id, $body);
        break;
    default:
        http_response_code(404);
}

/* Handlers */
function get_handler(
    DatabaseConnection $conn, int $user_id
): void {

    NotificationsController::getUpcomingNotifications($conn, $user_id);
}