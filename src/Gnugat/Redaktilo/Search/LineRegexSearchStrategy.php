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
 * Tries to match the given regex against each lines.
 */
class LineRegexSearchStrategy extends LineSearchStrategy
{
    protected function findIn(array $lines, mixed $pattern): int|false
    {
        $found = preg_grep($pattern, $lines);
        if (empty($found)) {
            return false;
        }

        return key($found);
    }

    public function supports(mixed $pattern): bool
    {
        if (!is_string($pattern)) {
            return false;
        }

        // Ignores the warning triggered by preg_match when the pattern isn't valid
        set_error_handler(static fn (): bool => true);

        try {
            return false !== preg_match($pattern, '');
        } finally {
            restore_error_handler();
        }
    }
}
