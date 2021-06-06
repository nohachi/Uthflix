<?php


namespace Middlewares;

require_once __DIR__.'/../../utils/utils.php';

class CompanyValidate {
    public static function validateEpisodesSeasons($body): bool {
        if(
            (isset($body['episodes']) && !isset($body['seasons']) ||
            (isset($body['episodes']) && $body['episodes'] <= 0) ||
            (isset($body['seasons']) && !isset($body['episodes'])) ||
            (isset($body['seasons']) && $body['seasons'] <= 0))
        ) {
            return false;
        }
        return true;
    }

    public static function validateNewContributors($body): bool {
        foreach($body as $contributor) {
            if(!isset($contributor['name']) || !isset($contributor['type'])) {
                return false;
            }
        }
        return true;
    }

    public static function newEntry(array $body): bool {
        /* Id is being taken from auth token */
        if(
            !isset($body['name']) ||
            !isset($body['duration']) ||
            !isset($body['description']) ||
            !isset($body['release_year']) ||
            !isset($body['categories']) ||
            !isset($body['contributors']) ||
            !self::validateEpisodesSeasons($body) ||
            !is_array($body['categories']) ||
            !is_array($body['contributors']) ||
            (isset($body['new_contributors']) && !self::validateNewContributors($body['new_contributors']))
        ) {
            return false;
        }
        return true;
    }
}