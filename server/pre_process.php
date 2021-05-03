<?php

use Controllers\AdminController\AdminUserController;
use Controllers\SessionController;
use Bramus\Router\Router;
use Controllers\UserController;
use Middlewares\Auth;
use Middlewares\RoleAuth;
use Middlewares\UserValidate;

require_once __DIR__.'/vendor/autoload.php';

require_once __DIR__.'/middlewares/Auth.php';
require_once __DIR__.'/middlewares/RoleAuth.php';
require_once __DIR__.'/middlewares/validators/UserValidate.php';

require_once __DIR__.'/classes/DatabaseConnection.php';

require_once __DIR__.'/controllers/SessionController.php';
require_once __DIR__.'/controllers/UserController.php';
require_once __DIR__ . '/controllers/AdminController/AdminUserController.php';

function setup(): array {
    /* Environment variables */
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '.env');
    $dotenv->load();

    /* Database connection */
    $conn = new DatabaseConnection();

    /* Get headers */
    $headers = getallheaders();

    /* Get body */
    $body = json_decode(file_get_contents('php://input'), JSON_THROW_ON_ERROR);

    /* Setup response headers */
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access");
    header("Access-Control-Allow-Methods: POST");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    return [$conn, $headers, $body];
}