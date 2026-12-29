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

namespace Gnugat\Redaktilo\Search;

use Gnugat\Redaktilo\Text;

/**
 * Prepares a subset of lines for the lookup.
 */
abstract class LineSearchStrategy implements SearchStrategy
{
    public function findAbove(Text $text, mixed $pattern, ?int $location = null): int|false
    {
        $location ??= $text->getCurrentLineNumber();
        $lines = $text->getLines();
        $aboveLines = array_slice($lines, 0, $location, true);
        $reversedAboveLines = array_reverse($aboveLines, true);

        return $this->findIn($reversedAboveLines, $pattern);
    }

    public function findBelow(Text $text, mixed $pattern, ?int $location = null): int|false
    {
        $location = ($location ?? $text->getCurrentLineNumber()) + 1;
        $lines = $text->getLines();
        $belowLines = array_slice($lines, $location, null, true);

        return $this->findIn($belowLines, $pattern);
    }

    /**
     * @param array<int, string> $lines
     */
    abstract protected function findIn(array $lines, mixed $pattern): int|false;
}
