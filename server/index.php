<?php

use Controllers\AdminController\CompanyController;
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
require_once __DIR__.'/controllers/AdminController/CompanyController.php';

/* Environment variables */
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '.env');
$dotenv->load();

/* Database connection */
$conn = new DatabaseConnection();

/* Router */
$router = new Router();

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

/*
 * Setup routes
 */

/* Session routes */
$router->post('/session', function() use($conn, $body) {
    SessionController::newSession($conn, $body);
});

/* User routes */
$router->post('/user', function() use($conn, $body) {

    if(empty($body)) {
        http_response_code(400);
        return;
    }

    if(!UserValidate::newUserBody($body)) {
        http_response_code(422);
        return;
    }

    UserController::newUser($conn, $body);
});

$router->get('/user/{username}', function($username) use($conn) {
    UserController::getUser($conn, $username);
});

$router->patch('/user', function() use($conn, $headers, $body) {

    if(!$body) {
        http_response_code(400);
        return;
    }

    $auth = new Auth($conn, $headers);

    if(!$auth->isAuth()) {
        http_response_code(401);
        return;
    }

    $id = $auth->getTokenId();

    if(!UserValidate::updateUserBody($body)) {
        http_response_code(422);
        return;
    }

    UserController::updateUser($conn, $id, $body);
});

$router->delete('/user', function() use($conn, $headers, $body) {

    $auth = new Auth($conn, $headers);

    if(!$auth->isAuth()) {
        http_response_code(401);
        return;
    }

    $id = $auth->getTokenId();

    if(empty($body)) {
        http_response_code(400);
        return;
    }

    $password = $body['password'];

    UserController::deleteUser($conn, $id, $password);
});

/* Admin routes */
$router->get('/admin/companies', function() use($conn, $headers) {

    $roleAuth = new RoleAuth($conn, $headers);

    if(!$roleAuth->isAuthRole(2)) {
        http_response_code(404);
        return;
    }

    CompanyController::getCompanies($conn);
});

$router->patch('/admin/company/{id}', function($company_id) use($conn) {
    UserController::getUser($conn, $company_id);
});

$router->run();