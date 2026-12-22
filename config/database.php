<?php

/**
 * -----------------------------------------------------------------------------
 * Start database service.
 * -----------------------------------------------------------------------------
 * describe connections to establish connecting to multiple databases.
 * -----------------------------------------------------------------------------
 */

declare(strict_types=1);

use Lion\Database\Connection;

return [
    Connection::CONNECTION_DEFAULT => env('DB_DEFAULT', 'local'),
    Connection::CONNECTION_CONNECTIONS => [
        env('DB_DEFAULT', 'local') => [
            Connection::CONNECTION_TYPE => env('DB_TYPE', 'mysql'),
            Connection::CONNECTION_HOST => env('DB_HOST', 'mysql'),
            Connection::CONNECTION_PORT => env('DB_PORT', 3306),
            Connection::CONNECTION_DBNAME => env('DB_NAME', 'lion_database'),
            Connection::CONNECTION_USER => env('DB_USER', 'root'),
            Connection::CONNECTION_PASSWORD => env('DB_PASSWORD', 'lion'),
        ],
    ],
];
