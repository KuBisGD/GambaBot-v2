<?php

declare(strict_types=1);

namespace App\GambaBot;

use Discord\Discord;
use Exception;

final class GambaBot extends Discord
{
    private static ?self $bot = null;

    private function __construct(array $options = [])
    {
        parent::__construct($options);
    }
    
    public static function initiate(array $options = []): void
    {
        if (self::$bot instanceof self) {
            throw new Exception(self::class.' already been initiated');
        }

        self::$bot = new self($options);
    }

    public static function instance(): self
    {
        if (self::$bot === null) {
            throw new Exception(self::class.' has not been initiated');
        }

        return self::$bot;
    }
}