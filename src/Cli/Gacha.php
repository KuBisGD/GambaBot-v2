<?php

declare(strict_types=1);

namespace App\GambaBot\Cli;

use App\GambaBot\Cli\Attribute\Helper;
use App\GambaBot\Cli\Output\CMDOutput;
use App\GambaBot\Cli\Output\FontColor;
use ReflectionFunction;

final class Gacha
{
    public const string DEFAULT_NAMESPACE = 'core';

    public static function handle(ArgInput $arg): void
    {
        $commandName = $arg->name;

        if (str_contains($arg->name, ':')) {

            // [$ns, $name] = explode('\\', $arg->name);

            $commandName = str_replace(':', '\\', $commandName);
            
        } else { 
            $commandName = self::DEFAULT_NAMESPACE.'\\'.$commandName;
        }

        if (! function_exists($commandName)) {
            self::terminateDoesNotExists($arg->name);
        }

        $helper = new ReflectionFunction($commandName)->getAttributes(Helper::class);

        if (! empty($helper)) {
            self::terminateDoesNotExists($arg->name);
        }

        call_user_func($commandName, ...$arg->args);
    }

    /**
     * Exit process with code 255.
     *
     * @param string $name Name of missing function.
     * @return never
     */
    private static function terminateDoesNotExists(string $name): never
    {
        echo CMDOutput::create(FontColor::BRIGHT_RED, $name.' does not exist'), PHP_EOL;
        exit (255);
    }
}