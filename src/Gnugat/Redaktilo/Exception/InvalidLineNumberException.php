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

use Gnugat\Redaktilo\Text;

/**
 * Thrown if the given line number isn't a positive integer strictly inferior to
 * the total number of lines in text.
 *
 * @api
 */
class InvalidLineNumberException extends InvalidArgumentException
{
    public function __construct(
        private mixed $lineNumber,
        private Text $text,
        string $message,
    ) {
        parent::__construct($message);
    }

    public function getLineNumber(): mixed
    {
        return $this->lineNumber;
    }

    public function getText(): Text
    {
        return $this->text;
    }
}
