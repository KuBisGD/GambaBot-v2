<?php

declare(strict_types=1);

namespace App\GambaBot\Database\Mongo;

use MongoDB\Client;
use MongoDB\Collection;

use function App\GambaBot\env;

/**
 * Undocumented class
 */
final class MongoDB
{
    private static ?Client $client = null;

    private function __construct() {}

    /**
     * Gets the mongodb client
     *
     * @return Client
     */
    public static function getClient(): Client
    {
        if (self::$client instanceof Client) {
            return self::$client;
        }

        self::$client = new Client(env('MONGODB_URI', 'mongodb://localhost:27017'));

        return self::$client;
    }

    /**
     * Gets the mongodb collection.
     *
     * @param string $collection
     * @return Collection
     */
    public static function getCollection(string $collection): Collection
    {
        return self::getClient()
            ->{env('DB_NAME', 'GAMBA_BOT_DB')}
            ->{$collection};
    }
}