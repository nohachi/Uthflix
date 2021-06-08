<?php

namespace Middlewares;

require_once __DIR__.'/../../utils/utils.php';

class UserValidate {
    public static function newUserBody(array $body): bool {
        if(
            empty($body['username']) ||
            empty($body['password']) ||
            !match_regex($body['username'], 'username') ||
            !match_regex($body['password'], 'password') ||
            /* Name is optional but must exist as prop. */
            !isset($body['name']) ||
            (!empty($body['name']) && !match_regex($body['name'], 'name'))
        ) {
            return false;
        }

        return true;
    }

    public static function updateUserBody(array $body): bool {
        return self::newUserBody($body);
    }
}