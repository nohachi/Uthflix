<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../utils.php';

class Repository {
    private static function selectSerialiser($columns, $selectors): ?array {
        $columns = serialise_table_columns($columns);
        $selectors_string = serialise_selectors($selectors);

        if(!$selectors || !$columns) {
            return null;
        }

        return [$columns, $selectors_string];
    }

    protected static function selectFirstQuery(
        DatabaseConnection $conn, string $table, array $selectors, array $columns = ['*']
    ): ?array {

        [$columns, $selectors_string] = self::selectSerialiser($columns, $selectors);

        return $conn->selectFirstQuery(
            'SELECT '.$columns.' FROM '.$table.' WHERE '.$selectors_string.';',
            $selectors
        );
    }

    protected static function selectQuery(
        DatabaseConnection $conn, string $table, array $selectors, array $columns = ['*']
    ): ?array {

        [$columns, $selectors_string] = self::selectSerialiser($columns, $selectors);

        return $conn->selectQuery(
            'SELECT '.$columns.' FROM '.$table.' WHERE '.$selectors_string.';',
            $selectors
        );
    }

    /*
     * Selectors must have the following format:
     * [
     *      [id => 1],
     *      [id => 3],
     *      etc
     * ]
    */
    protected static function selectQueryByMultipleIds(
        DatabaseConnection $conn, string $table, array $selectors, array $columns = ['*']
    ): ?array {
        $selectors_string = serialise_selectors_same_column($selectors, 'id');
        $columns = serialise_table_columns($columns);

        if(!$selectors) {
            return null;
        }

        return $conn->selectQuery(
            'SELECT '.$columns.' FROM '.$table.' WHERE '.$selectors_string.';');
    }

    protected static function updateQuery(
        DatabaseConnection $conn, string $table, array $selectors, array $values
    ): ?bool {

        $string_values = serialise_setters($values);
        $string_selectors = serialise_selectors($selectors);

        if(!$selectors || !$string_values) {
            return false;
        }

        /* Handle duplicates */
        foreach($selectors as $k => $v) {
            if(array_key_exists($k, $values)) {
                $new_key = $k.'2';
                $string_selectors = str_replace(
                    ':'.$k,
                    ':'.$new_key,
                    $string_selectors
                );
                $selectors[$new_key] = $v;
                unset($selectors[$k]);
            }
        }

        return $conn->updateQuery(
            'UPDATE '.$table.' SET '.$string_values.' WHERE '.$string_selectors.';',
            array_merge($values, $selectors),
        );
    }

    protected static function deleteQuery(
        DatabaseConnection $conn, string $table, array $selectors
    ): bool {

        $string_selectors = serialise_selectors($selectors);

        if(!$selectors) {
            return false;
        }
        
        return $conn->updateQuery(
            'DELETE FROM '.$table.' WHERE '.$string_selectors.';',
            $selectors,
        );
    }

    protected static function insertQuery(
        DatabaseConnection $conn, string $table, array $data
    ): bool {
        $columns = serialise_table_columns(array_keys($data));
        $values = serialise_values(array_keys($data));

        if(!$columns || !$values) {
            return false;
        }

        return $conn->insertQuery(
            'INSERT INTO '.$table.' ('.$columns.') VALUES ('.$values.');',
            $data,
        );
    }

    public static function insertMultiple(
        DatabaseConnection $conn, string $table, array $data
    ): bool {
        /* Serialise columns. */
        $columns_string = '(';
        $columns = $data[0];
        foreach($columns as $k => $v) {
            $columns_string .= $k.', ';
        }
        $columns_string = substr($columns_string, 0, -2);
        $columns_string .= ')';

        /* Serialise values. */
        $values_string = '';
        foreach($data as $row) {
            $next_values = '';
            foreach($row as $v) {
                $next_values .= '\''.$v.'\', ';
            }
            $next_values = substr($next_values, 0, -2);
            $values_string .= '('.$next_values.'), ';
        }
        $values_string = substr($values_string, 0, -2);

        return $conn->insertQuery(
            'INSERT INTO '.$table.' '.$columns_string.' VALUES '.$values_string.';'
        );
    }
}