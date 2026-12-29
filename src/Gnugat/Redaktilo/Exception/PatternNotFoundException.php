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

namespace Gnugat\Redaktilo\Exception;

use Gnugat\Redaktilo\File;
use Gnugat\Redaktilo\Text;

/**
 * Thrown if the pattern given to the SearchEngine couldn't match anything in
 * the Text.
 *
 * @api
 */
class PatternNotFoundException extends \RuntimeException implements Exception
{
    public function __construct(
        private mixed $pattern,
        private Text $text,
    ) {
        $patternMessage = 'given pattern';
        if (is_string($this->pattern) || is_int($this->pattern)) {
            $patternMessage .= ' "'.$this->pattern.'"';
        }
        $textMessage = 'the given text';
        if ($this->text instanceof File) {
            $textMessage = 'the given file '.$this->text->getFilename();
        }

        $message = sprintf('The %s couldn\'t be find in %s', $patternMessage, $textMessage);

        parent::__construct($message);
    }

    public function getPattern(): mixed
    {
        return $this->pattern;
    }

    public function getText(): Text
    {
        return $this->text;
    }
}
