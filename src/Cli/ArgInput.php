<?php

declare(strict_types=1);

namespace App\GambaBot\Cli;

readonly class ArgInput
{
    public string $name;

    public array $args;

    public function __construct()
    {
        global $argv, $argc;
        if ($argc < 2) {

            exit (1);
        }

        $this->name = isset($argv[1]) ? $argv[1] : '';
        $args = [];
        
        for ($i = 2; $i < $argc;) {
            $args[str_replace(['-', '/', ':'], '', $argv[$i++])] = $argv[$i++] ?? null;
        }

        $this->args = $args;
    }
}