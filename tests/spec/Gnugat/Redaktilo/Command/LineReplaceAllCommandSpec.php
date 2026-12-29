<?php

declare(strict_types=1);

/*
 * This file is part of the Redaktilo project.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace spec\Gnugat\Redaktilo\Command;

use Gnugat\Redaktilo\Command\Sanitizer\TextSanitizer;
use Gnugat\Redaktilo\EditorFactory;
use Gnugat\Redaktilo\Exception\InvalidArgumentException;
use Gnugat\Redaktilo\Service\ContentFactory;
use Gnugat\Redaktilo\Text;
use PhpSpec\ObjectBehavior;

class LineReplaceAllCommandSpec extends ObjectBehavior
{
    const PATTERN = '/snigger/';
    const REPLACEMENT = 'mocker';

    private $contentFactory;

    function let(): void
    {
        $this->contentFactory = new ContentFactory();
        $textSanitizer = new TextSanitizer();

        $this->beConstructedWith($this->contentFactory, $textSanitizer);
    }

    function it_is_a_command(): void
    {
        $this->shouldImplement('Gnugat\Redaktilo\Command\Command');
    }

    function it_replaces_all_occurences(): void
    {
        $editor = EditorFactory::createEditor();
        $filename = __DIR__.'/../../../../fixtures/sources/life-of-brian.txt';
        $text = $editor->open($filename);

        $expectedFilename = __DIR__.'/../../../../fixtures/expectations/life-of-brian-replace-all.txt';
        $expectedContent = file_get_contents($expectedFilename);

        $this->execute([
            'text' => $text,
            'pattern' => self::PATTERN,
            'replacement' => self::REPLACEMENT,
        ]);

        $actualContent = $this->contentFactory->make($text);
        expect($actualContent)->toBe($expectedContent);
    }

    function it_fails_when_the_pattern_is_not_a_valid_regular_expression(): void
    {
        $text = Text::fromString("Egg\nBacon");

        set_error_handler(fn (): bool => true); // Ignores the warning triggered by preg_replace
        try {
            $this->shouldThrow(InvalidArgumentException::class)->duringExecute([
                'text' => $text,
                'pattern' => '/*/',
                'replacement' => self::REPLACEMENT,
            ]);
        } finally {
            restore_error_handler();
        }

        expect($text->getLines())->toBe(['Egg', 'Bacon']);
    }
}
