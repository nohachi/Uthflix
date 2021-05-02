<?php

namespace Middlewares;

use DatabaseConnection;

require_once __DIR__.'/../utils.php';
require_once __DIR__.'/Auth.php';

class RoleAuth extends Auth {
    public function __construct(DatabaseConnection $conn, array $headers) {
        parent::__construct($conn, $headers);
    }

    public function isAuthRole(int $authRole): bool {
        $auth = new Auth($this->conn, $this->headers);

        if(!$auth->isAuth()) {
            return false;
        }

        $id = parent::getTokenId();

        if(!isset($id)) {
            return false;
        }

        $result = $this->conn->selectFirstQuery('SELECT role FROM users WHERE id = :id', [
            'id' => $id,
        ]);

        if(!count($result)) {
            return false;
        }

        if($result['role'] < $authRole) {
            return false;
        }

        return true;
    }
}