<?php


namespace Middlewares;

class AdminValidate {
    public static function updateUserData(array $body): bool {
        if(
            !isset($body['username']) ||
            !isset($body['role']) ||
            $body['role'] > 2 ||
            $body['role'] < 0 ||
            !match_regex($body['username'], 'username') ||
            (isset($body['password']) && !match_regex($body['password'], 'password')) ||
            /* Name is optional but must exist as prop. */
            !isset($body['name']) ||
            (!empty($body['name']) && !match_regex($body['name'], 'name')) ||
            !isset($body['banned'])
        ) {
            return false;
        }

        return true;
    }
}