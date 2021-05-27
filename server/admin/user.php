<?php

use Controllers\AdminUserController;
use Middlewares\AdminValidate;

require_once __DIR__.'/../pre_process.php';
require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../middlewares/validators/AdminValidate.php';
require_once __DIR__ . '/../controllers/AdminUserController.php';

[$conn, $headers, $body] = setup();

/* Admin middleware. */
if(
    (!isset($_SESSION['id']) || !authRole($conn, $_SESSION['id'], 2))
    && $_SERVER['REQUEST_METHOD'] != 'OPTIONS'
) {
    http_response_code(401);
    return;
}

$id = $_SESSION['id'] ?? null;

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if(isset($_GET['id'])) {
            get_by_id_handler($conn, $_GET['id']);
            return;
        }
        else if(isset($_GET['role'])) {
            get_all_handler($conn, $_GET['role']);
            return;
        }
        http_response_code(404);
        break;
    case 'PATCH':
        if(isset($_GET['id'])) {
            update_user_handler($conn, $id, $_GET['id'], $body);
        }
        break;
    case 'DELETE':
        if(isset($_GET['id'])) {
            delete_user_handler($conn, $id, $_GET['id'], $body);
        }
        break;
    case 'OPTIONS':
        options_handler();
        break;
    default:
        http_response_code(404);
}

function get_all_handler(DatabaseConnection $conn, int $role): void {
    AdminUserController::getUsersByRole($conn, $role);
}

function get_by_id_handler(DatabaseConnection $conn, int $id): void {
   AdminUserController::getUserById($conn, $id);
}

function update_user_handler(
    DatabaseConnection $conn, int $admin_id, int $user_id, ?array $body
): void {

    if(!isset($body)) {
        http_response_code(401);
        return;
    }

    if(!AdminValidate::updateUserData($body['data'])) {
        http_response_code(422);
        return;
    }

    AdminUserController::updateUser($conn, $admin_id, $user_id, $body);
}

function delete_user_handler(
    DatabaseConnection $conn, int $admin_id, int $user_id, ?array $body
) {

    if(!$body) {
        http_response_code(401);
        return;
    }

    AdminUserController::deleteUser($conn, $admin_id, $user_id, $body);
}

function options_handler(): void {
    header('Access-Control-Allow-Origin','http://localhost:3000');
    header('Access-Control-Allow-Methods','GET, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Credentials', 'true');

    header('Access-Control-Allow-Headers','Content-Type, Cookie, Set-Cookie');

    http_response_code(204);
}