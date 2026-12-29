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

/**
 * Thrown if the string given to LineBreak service contains different line breaks.
 *
 * @api
 */
class DifferentLineBreaksFoundException extends \RuntimeException implements Exception
{
    public function __construct(
        private string $string,
        private int $numberLineBreakOther,
        private int $numberLineBreakWindows,
    ) {
        $message = sprintf(
            'The given string contains different line breaks, %d LF (\'\n\', usually found on Unix/Linux systems) and %d CR+LF (\'\r\n\', usually found on Windows systems)',
            $this->numberLineBreakOther,
            $this->numberLineBreakWindows,
        );

        parent::__construct($message);
    }

    public function getString(): string
    {
        return $this->string;
    }

    public function getNumberLineBreakOther(): int
    {
        return $this->numberLineBreakOther;
    }

    public function getNumberLineBreakWindows(): int
    {
        return $this->numberLineBreakWindows;
    }
}
