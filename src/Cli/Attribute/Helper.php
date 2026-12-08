<?php

declare(strict_types=1);

namespace App\GambaBot\Cli\Attribute;

use Attribute;

/**
 * Makes the function unable to be called as a console command.
 */
#[Attribute(Attribute::TARGET_FUNCTION)]
final class Helper {}
