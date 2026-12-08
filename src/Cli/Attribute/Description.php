<?php

declare(strict_types=1);

namespace App\GambaBot\Cli\Attribute;

use Attribute;
use App\GambaBot\Cli\Output\FontColor;
use App\GambaBot\Cli\Output\CMDOutput;

#[Attribute(Attribute::TARGET_FUNCTION)]
final readonly class Description
{
    /**
     * @param string|null $description
     * @param string|null $usage
     * @param array<string, string>|null $parameters
     */
    public function __construct(
        public ?string $description = null,
        public ?string $usage = null,
        public ?array $parameters = null
    ) {}

    public function printFullDescription(): void
    {
        $description = CMDOutput::create(
            FontColor::BRIGHT_YELLOW, PHP_EOL.'DESCRIPTION'.PHP_EOL,
            FontColor::WHITE, '  '.$this->description.PHP_EOL.PHP_EOL,
            FontColor::BRIGHT_YELLOW, 'USAGE'.PHP_EOL,
            FontColor::WHITE, '  '.$this->usage.PHP_EOL.PHP_EOL,
        );

        if ($this->parameters !== null) {
            $description->add('OPTIONS'.PHP_EOL,FontColor::BRIGHT_YELLOW);
            foreach ($this->parameters as $var => $desc) {
                $description->add('  '.$var.'  ', FontColor::BRIGHT_GREEN);
                $description->add($desc.PHP_EOL);
            }
        }
        
        echo $description;
    }
}
