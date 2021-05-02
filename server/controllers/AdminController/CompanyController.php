<?php

namespace Controllers\AdminController;

class CompanyController {
    public static function getCompanies($conn) {
        $result = $conn
            ->selectQuery('SELECT id, username, name FROM users WHERE role = 1');

        echo json_encode($result);
    }

    public static function getCompanyById($conn, $id) {
        $result = $conn->selectFirstQuery('SELECT id, username, name FROM users WHERE id = :id AND role = 1;', [
            'id' => $id
        ]);

        if(!$result) {
            http_response_code(404);
        }

        echo json_encode($result);
    }
}