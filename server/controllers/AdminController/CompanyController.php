<?php

namespace Controllers\AdminController;

class CompanyController {
    public static function getCompanies($conn) {
        $result = $conn
            ->selectQuery('SELECT id, username, name FROM users WHERE role = 1');

        echo json_encode($result);
    }
}