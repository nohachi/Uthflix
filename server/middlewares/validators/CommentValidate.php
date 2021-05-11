<?php

namespace Middlewares;

class CommentValidate {
    public static function newComment(array $body): bool {
        if(
            !isset($body['entry_id']) ||
            !isset($body['user_id']) ||
            !isset($body['rating']) ||
            !isset($body['comment'])
        ) {
            return false;
        }
        return true;
    }

    public static function updateComment(array $body): bool {
        if(
            !isset($body['rating']) ||
            !isset($body['comment'])
        ) {
            return false;
        }
        return true;
    }
}