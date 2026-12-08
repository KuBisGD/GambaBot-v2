<?php

declare(strict_types=1);

namespace App\GambaBot\Cli\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_FUNCTION)]
final class Prefix 
{
    public function __construct(public string $prefix) {}
}
