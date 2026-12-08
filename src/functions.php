<?php

declare(strict_types=1);

namespace App\GambaBot;

function env(string $value, mixed $default = null): mixed
{
    return $_ENV[$value] ?? $default;
}