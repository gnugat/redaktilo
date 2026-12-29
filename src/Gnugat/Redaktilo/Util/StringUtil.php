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

namespace Gnugat\Redaktilo\Util;

use Gnugat\Redaktilo\Exception\DifferentLineBreaksFoundException;
use Gnugat\Redaktilo\Exception\InvalidArgumentException;

/**
 * @author Wouter J <wouter@wouterj.nl>
 */
final class StringUtil
{
    const LINE_BREAK_OTHER = "\n";
    const LINE_BREAK_WINDOWS = "\r\n";

    /**
     * @return array<int, string>
     *
     * @throws InvalidArgumentException If the string cannot be broken into lines
     */
    public static function breakIntoLines(string $string): array
    {
        $lines = preg_split('/\R/', $string);
        if (false === $lines) {
            throw new InvalidArgumentException('Failed to break the string into lines: '.preg_last_error_msg());
        }

        return $lines;
    }

    /**
     * @throws DifferentLineBreaksFoundException If the string has both Unix and Windows line breaks
     */
    public static function detectLineBreak(string $string): string
    {
        $numberLineBreakWindows = substr_count($string, self::LINE_BREAK_WINDOWS);
        $numberLineBreakOther = substr_count($string, self::LINE_BREAK_OTHER) - $numberLineBreakWindows;

        if (0 === $numberLineBreakOther && 0 === $numberLineBreakWindows) {
            return PHP_EOL;
        }

        if ($numberLineBreakOther > 0 && $numberLineBreakWindows > 0) {
            throw new DifferentLineBreaksFoundException($string, $numberLineBreakOther, $numberLineBreakWindows);
        }

        return $numberLineBreakOther > 0 ? self::LINE_BREAK_OTHER : self::LINE_BREAK_WINDOWS;
    }
}
