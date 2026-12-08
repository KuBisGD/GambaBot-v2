<?php

declare(strict_types=1);

namespace core
{

    use App\GambaBot\Cli\Attribute\Description;
    use App\GambaBot\Cli\Attribute\Helper;
    use App\GambaBot\Cli\Output\CMDOutput;
    use App\GambaBot\Cli\Output\FontColor;
    use ReflectionException;
    use ReflectionFunction;

    #[Description(
        description: 'Displays this message',
        usage: \COMMAND.' help -h [COMMAND NAME]',
        parameters: ['h' => 'command name']
    )]
    function help($h = null): void
    {
        if ($h === null) {
            new Description(
                description: 'Use the help command do display information about commands'
                    .PHP_EOL
                    .'  Check '.__FILE__.' for all commands',
                usage: \COMMAND.' help -h [COMMAND NAME] (try: php gacha help -h core:help)',
                parameters: ['h' => 'command name']
            )->printFullDescription();
            return;
        }

        $functionName = str_replace(':', '\\', $h);

        try {
            $refl = new ReflectionFunction($functionName);

            if (! empty($refl->getAttributes(Helper::class))) {
                throw new ReflectionException('Function ' . $functionName . '() does not exists');
            }

            $description = array_first($refl->getAttributes(Description::class));
            /** @var \ReflectionAttribute<Description> */
            $description?->newInstance()->printFullDescription();
        } catch (ReflectionException $ex) {
            echo CMDOutput::create(FontColor::BRIGHT_RED, $ex->getMessage()), PHP_EOL;
        }
    }

    #[Description(
        description: 'This command is used for testing',
        usage: \COMMAND.' test',
    )]
    function test() {
        echo 'testing testing testing',PHP_EOL;
    }
}

namespace bot
{

    use App\GambaBot\Cli\Attribute\Helper;
    use App\GambaBot\Cli\Attribute\Description;

    #[Description(
        description: 'Displays a message to the console',
        usage: \COMMAND.' bot:say -m [MESSAGE]',
        parameters: ['m' => 'Message to display']
    )]
    function say($m): void
    {
        echo 'The bot says: ', $m, PHP_EOL;
    }

    #[Helper]
    function testing(): void
    {
        echo 'hello world';
    }
}
