<?php

declare(strict_types=1);

use App\GambaBot\GambaBot;
use Discord\Discord;
use Discord\WebSockets\Intents;

use function App\GambaBot\env;

GambaBot::initiate([
    'token' => env('BOT_TOKEN'),
    'loadAllMembers' => true,
    'intents' => Intents::getDefaultIntents() | Intents::GUILDS | Intents::GUILD_MEMBERS
]);

GambaBot::instance()->on('init', function (Discord $discord): void {
    
    $discord->on('heartbeat', function (): void {
        echo 'FOUND HB', PHP_EOL;
    });
});
