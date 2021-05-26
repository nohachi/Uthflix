<?php

use Controllers\NotificationsController;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/controllers/NotificationsController.php';

[$conn, $headers, $body] = setup();

/* User middleware. */
if(!isset($_SESSION['id']) && $_SERVER['REQUEST_METHOD'] != 'OPTIONS') {
    http_response_code(401);
    return;
}

$user_id = $_SESSION['id'];

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        post_handler($conn, $user_id, $body);
        break;
    case 'GET':
        if(isset($_GET['id'])) {
            get_by_entry_id_handler($conn, $_GET['id']);
        } else {
            get_handler($conn, $user_id);
        }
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
    case 'OPTIONS':
        options_handler();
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

function get_by_entry_id_handler(
    DatabaseConnection $conn, int $id
): void {

    NotificationsController::getById($conn, $id);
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

function options_handler(): void {
    header('Access-Control-Allow-Origin','http://localhost:3000');
    header('Access-Control-Allow-Methods','POST, GET, DELETE, OPTIONS');
    header('Access-Control-Allow-Credentials', 'true');

    header('Access-Control-Allow-Headers','Content-Type, Cookie, Set-Cookie');

    http_response_code(204);
}