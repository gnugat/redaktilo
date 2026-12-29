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

namespace Gnugat\Redaktilo\Command;

use Gnugat\Redaktilo\Command\Sanitizer\TextSanitizer;
use Gnugat\Redaktilo\Exception\InvalidArgumentException;
use Gnugat\Redaktilo\Service\ContentFactory;
use Gnugat\Redaktilo\Text;

/**
 * Replaces all occurences of pattern in Text by given replacement.
 */
class LineReplaceAllCommand implements Command
{
    public function __construct(
        private ContentFactory $contentFactory,
        private TextSanitizer $textSanitizer,
    ) {
    }

    /**
     * @param array<string, mixed> $input
     *
     * @throws InvalidArgumentException If the pattern isn't a valid regular expression
     */
    public function execute(array $input): void
    {
        $text = $this->textSanitizer->sanitize($input);
        $pattern = $input['pattern'];
        $replacement = $input['replacement'];

        $content = $this->contentFactory->make($text);
        $replacedContent = preg_replace($pattern, $replacement, $content);
        if (null === $replacedContent) {
            throw new InvalidArgumentException('Invalid pattern');
        }
        $replacedText = Text::fromString($replacedContent);
        $text->setLines($replacedText->getLines());
    }

    public function getName(): string
    {
        return 'replace_all';
    }
}
