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

/**
 * Matches the lines which are exactly the same as the given pattern.
 */
class SameSearchStrategy extends LineSearchStrategy
{
    protected function findIn(array $lines, mixed $pattern): int|false
    {
        return array_search($pattern, $lines, true);
    }

    public function supports(mixed $pattern): bool
    {
        if (!is_string($pattern)) {
            return false;
        }

        return !str_contains($pattern, "\n");
    }
}
