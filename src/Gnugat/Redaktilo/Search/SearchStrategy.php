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
 * A lookup strategy supporting a specific kind of pattern.
 *
 * @api
 */
interface SearchStrategy
{
    /**
     * Looks for the given pattern from the given line number ($location) to the
     * top of the Text.
     * If no line number is given, the current line number of the text is used.
     * If the pattern doesn't match anything, returns false.
     */
    public function findAbove(Text $text, mixed $pattern, ?int $location = null): int|false;

    /**
     * Looks for the given pattern from the given line number ($location) to the
     * bottom of the Text.
     * If no line number is given, the current line number of the text is used.
     * If the pattern doesn't match anything, returns false.
     */
    public function findBelow(Text $text, mixed $pattern, ?int $location = null): int|false;

    public function supports(mixed $pattern): bool;
}
