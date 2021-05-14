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
    case 'POST':
        post_handler($conn, $user_id, $body);
        break;
    case 'GET':
        get_handler($conn, $user_id);
        break;
    case 'PATCH':
        if(isset($_GET['id'])) {
            patch_handler($conn, $user_id, $_GET['id'], $body);
            return;
        }
        http_response_code(404);
        break;
    case 'DELETE':
        if(isset($_GET['id'])) {
            delete_handler($conn, $user_id, $_GET['id']);
            return;
        }
        http_response_code(400);
        break;
    default:
        http_response_code(404);
}

/* Handlers */
function post_handler(
    DatabaseConnection $conn, int $user_id, array $body
): void {

    NotificationsController::addNotification($conn, $user_id, $body);
}

function get_handler(
    DatabaseConnection $conn, int $user_id
): void {

    NotificationsController::getNotifications($conn, $user_id);
}

function patch_handler(
    DatabaseConnection $conn, int $user_id, int $notification_id, array $body
): void {

    NotificationsController::updateNotification($conn, $user_id, $notification_id, $body);
}

function delete_handler(
    DatabaseConnection $conn, int $user_id, int $notification_id
): void {

    NotificationsController::deleteNotification($conn, $user_id, $notification_id);
}